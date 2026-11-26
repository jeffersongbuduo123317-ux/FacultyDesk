<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Instructor;
use App\Models\StaffMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = AttendanceRecord::with([
            'instructor',
            'staffMember',
            'recordedBy'
        ]);

        if ($request->filled('date')) {
            $query->whereDate('attendance_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_type')) {
            if ($request->employee_type === 'instructor') {
                $query->whereNotNull('instructor_id');
            } elseif ($request->employee_type === 'staff') {
                $query->whereNotNull('staff_member_id');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('instructor', function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%");
                })->orWhereHas('staffMember', function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        $attendanceRecords = $query
            ->orderByDesc('attendance_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('attendance.index', compact('attendanceRecords'));
    }

    public function create()
    {
        $instructors = Instructor::orderBy('name')->get();
        $staffMembers = StaffMember::orderBy('name')->get();

        return view('attendance.create', compact(
            'instructors',
            'staffMembers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_type' => [
                'required',
                Rule::in(['instructor', 'staff'])
            ],
            'employee_id' => ['required', 'integer'],
            'attendance_date' => ['required', 'date'],
            'status' => [
                'required',
                Rule::in(['present', 'absent', 'late', 'half_day'])
            ],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        if (
            $validated['employee_type'] === 'instructor' &&
            !Instructor::whereKey($validated['employee_id'])->exists()
        ) {
            return back()->withInput()->withErrors([
                'employee_id' => 'The selected instructor does not exist.'
            ]);
        }

        if (
            $validated['employee_type'] === 'staff' &&
            !StaffMember::whereKey($validated['employee_id'])->exists()
        ) {
            return back()->withInput()->withErrors([
                'employee_id' => 'The selected staff member does not exist.'
            ]);
        }

        $instructorId = $validated['employee_type'] === 'instructor'
            ? $validated['employee_id']
            : null;

        $staffMemberId = $validated['employee_type'] === 'staff'
            ? $validated['employee_id']
            : null;

        if (!empty($validated['check_in']) && !empty($validated['check_out'])) {
            if ($validated['check_out'] <= $validated['check_in']) {
                return back()->withInput()->withErrors([
                    'check_out' => 'Check-out time must be later than check-in time.'
                ]);
            }
        }

        $duplicate = AttendanceRecord::whereDate(
            'attendance_date',
            $validated['attendance_date']
        );

        if ($instructorId) {
            $duplicate->where('instructor_id', $instructorId);
        } else {
            $duplicate->where('staff_member_id', $staffMemberId);
        }

        if ($duplicate->exists()) {
            return back()->withInput()->withErrors([
                'employee_id' => 'Attendance has already been recorded for this employee on this date.'
            ]);
        }

        AttendanceRecord::create([
            'instructor_id' => $instructorId,
            'staff_member_id' => $staffMemberId,
            'attendance_date' => $validated['attendance_date'],
            'status' => $validated['status'],
            'check_in' => $validated['check_in'] ?? null,
            'check_out' => $validated['check_out'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
            'recorded_by' => Auth::id(),
        ]);

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    public function edit(AttendanceRecord $attendance)
    {
        $attendance->load(['instructor', 'staffMember']);

        $instructors = Instructor::orderBy('name')->get();
        $staffMembers = StaffMember::orderBy('name')->get();

        return view('attendance.edit', compact(
            'attendance',
            'instructors',
            'staffMembers'
        ));
    }

    public function update(Request $request, AttendanceRecord $attendance)
    {
        $validated = $request->validate([
            'employee_type' => [
                'required',
                Rule::in(['instructor', 'staff'])
            ],
            'employee_id' => ['required', 'integer'],
            'attendance_date' => ['required', 'date'],
            'status' => [
                'required',
                Rule::in(['present', 'absent', 'late', 'half_day'])
            ],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        if (
            $validated['employee_type'] === 'instructor' &&
            !Instructor::whereKey($validated['employee_id'])->exists()
        ) {
            return back()->withInput()->withErrors([
                'employee_id' => 'The selected instructor does not exist.'
            ]);
        }

        if (
            $validated['employee_type'] === 'staff' &&
            !StaffMember::whereKey($validated['employee_id'])->exists()
        ) {
            return back()->withInput()->withErrors([
                'employee_id' => 'The selected staff member does not exist.'
            ]);
        }

       if (!empty($validated['check_in']) && !empty($validated['check_out'])) {
    if ($validated['check_out'] <= $validated['check_in']) {
        return back()->withInput()->withErrors([
            'check_out' => 'Check-out time must be later than check-in time.'
        ]);
    }
}
        $instructorId = $validated['employee_type'] === 'instructor'
            ? $validated['employee_id']
            : null;

        $staffMemberId = $validated['employee_type'] === 'staff'
            ? $validated['employee_id']
            : null;

        $duplicate = AttendanceRecord::whereDate(
            'attendance_date',
            $validated['attendance_date']
        )->where('id', '!=', $attendance->id);

        if ($instructorId) {
            $duplicate->where('instructor_id', $instructorId);
        } else {
            $duplicate->where('staff_member_id', $staffMemberId);
        }

        if ($duplicate->exists()) {
            return back()->withInput()->withErrors([
                'employee_id' => 'Attendance already exists for this employee on this date.'
            ]);
        }

        $attendance->update([
            'instructor_id' => $instructorId,
            'staff_member_id' => $staffMemberId,
            'attendance_date' => $validated['attendance_date'],
            'status' => $validated['status'],
            'check_in' => $validated['check_in'] ?? null,
            'check_out' => $validated['check_out'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance updated successfully.');
    }

    public function destroy(AttendanceRecord $attendance)
    {
        $attendance->delete();

        return redirect()
            ->route('attendance.index')
            ->with('success', 'Attendance record deleted successfully.');
    }
}
