<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLeave;
use App\Models\Instructor;
use App\Models\StaffMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LeaveController extends Controller
{
    /**
     * Display leave applications and summary statistics.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => [
                'nullable',
                Rule::in(['pending', 'approved', 'rejected']),
            ],
            'employee_type' => [
                'nullable',
                Rule::in(['instructor', 'staff']),
            ],
        ]);

        $query = AttendanceLeave::with([
            'instructor',
            'staffMember',
            'approvedBy',
        ]);

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['employee_type'])) {
            if ($validated['employee_type'] === 'instructor') {
                $query->whereNotNull('instructor_id');
            } else {
                $query->whereNotNull('staff_member_id');
            }
        }

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->whereHas('instructor', function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%");
                })->orWhereHas('staffMember', function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        $leaves = $query
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $totalLeaves = AttendanceLeave::count();

        $pendingLeaves = AttendanceLeave::where('status', 'pending')->count();

        $approvedLeaves = AttendanceLeave::where('status', 'approved')->count();

        $rejectedLeaves = AttendanceLeave::where('status', 'rejected')->count();

        return view('leaves.index', compact(
            'leaves',
            'totalLeaves',
            'pendingLeaves',
            'approvedLeaves',
            'rejectedLeaves'
        ));
    }

    /**
     * Display the leave application form.
     */
    public function create()
    {
        $instructors = Instructor::orderBy('name')->get();

        $staffMembers = StaffMember::orderBy('name')->get();

        return view('leaves.create', compact(
            'instructors',
            'staffMembers'
        ));
    }

    /**
     * Submit a new leave application.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_type' => [
                'required',
                Rule::in(['instructor', 'staff']),
            ],

            'employee_id' => [
                'required',
                'integer',
                'min:1',
            ],

            'leave_type' => [
                'required',
                Rule::in(['annual', 'sick', 'casual', 'emergency']),
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],

            'reason' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $instructorId = null;
        $staffMemberId = null;

        if ($validated['employee_type'] === 'instructor') {

            if (!Instructor::whereKey($validated['employee_id'])->exists()) {
                throw ValidationException::withMessages([
                    'employee_id' => 'The selected instructor does not exist.',
                ]);
            }

            $instructorId = $validated['employee_id'];

        } else {

            if (!StaffMember::whereKey($validated['employee_id'])->exists()) {
                throw ValidationException::withMessages([
                    'employee_id' => 'The selected staff member does not exist.',
                ]);
            }

            $staffMemberId = $validated['employee_id'];
        }

        // Prevent overlapping pending or approved leave applications.
        $overlapQuery = AttendanceLeave::whereIn('status', [
            'pending',
            'approved',
        ])
            ->whereDate('start_date', '<=', $validated['end_date'])
            ->whereDate('end_date', '>=', $validated['start_date']);

        if ($instructorId !== null) {
            $overlapQuery->where('instructor_id', $instructorId);
        } else {
            $overlapQuery->where('staff_member_id', $staffMemberId);
        }

        if ($overlapQuery->exists()) {
            throw ValidationException::withMessages([
                'start_date' => 'This employee already has an overlapping pending or approved leave request.',
            ]);
        }

        AttendanceLeave::create([
            'instructor_id' => $instructorId,
            'staff_member_id' => $staffMemberId,
            'leave_type' => $validated['leave_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('leaves.index')
            ->with('success', 'Leave request submitted successfully.');
    }

    /**
     * Approve a pending leave application.
     */
    public function approve(Request $request, AttendanceLeave $leave)
    {
        $validated = $request->validate([
            'decision_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($leave, $validated) {

            $lockedLeave = AttendanceLeave::whereKey($leave->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLeave->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Only pending leave requests can be approved.',
                ]);
            }

            // Lock the employee profile to serialize approval checks
            // for this employee.
            if ($lockedLeave->instructor_id !== null) {

                Instructor::whereKey($lockedLeave->instructor_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $overlapQuery = AttendanceLeave::where(
                    'instructor_id',
                    $lockedLeave->instructor_id
                );

            } else {

                StaffMember::whereKey($lockedLeave->staff_member_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $overlapQuery = AttendanceLeave::where(
                    'staff_member_id',
                    $lockedLeave->staff_member_id
                );
            }

            // Do not approve overlapping leave already approved
            // for the same employee.
            $overlapExists = $overlapQuery
                ->where('id', '!=', $lockedLeave->id)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $lockedLeave->end_date)
                ->whereDate('end_date', '>=', $lockedLeave->start_date)
                ->exists();

            if ($overlapExists) {
                throw ValidationException::withMessages([
                    'status' => 'This employee already has an overlapping approved leave period.',
                ]);
            }

            $lockedLeave->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'decision_notes' => $validated['decision_notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('leaves.index')
            ->with('success', 'Leave request approved successfully.');
    }

    /**
     * Reject a pending leave application.
     */
    public function reject(Request $request, AttendanceLeave $leave)
    {
        $validated = $request->validate([
            'decision_notes' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($leave, $validated) {

            $lockedLeave = AttendanceLeave::whereKey($leave->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLeave->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Only pending leave requests can be rejected.',
                ]);
            }

            $lockedLeave->update([
                'status' => 'rejected',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'decision_notes' => $validated['decision_notes'],
            ]);
        });

        return redirect()
            ->route('leaves.index')
            ->with('success', 'Leave request rejected successfully.');
    }
}
