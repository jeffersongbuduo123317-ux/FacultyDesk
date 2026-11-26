<?php

namespace App\Http\Controllers;

use App\Models\AttendanceHoliday;
use App\Models\AttendanceLeave;
use App\Models\AttendanceRecord;
use App\Models\Instructor;
use App\Models\StaffMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class InstructorController extends Controller
{
    public function dashboard(): View
    {
        $today = today();

        // Instructor department statistics
        $departmentStats = Instructor::query()
            ->selectRaw('department, COUNT(*) as total')
            ->groupBy('department')
            ->orderBy('department')
            ->get();

        // Today's attendance statistics
        $attendanceStats = AttendanceRecord::query()
            ->whereDate('attendance_date', $today)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Leave application statistics
        $leaveStats = AttendanceLeave::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Upcoming holidays
        $upcomingHolidays = AttendanceHoliday::query()
            ->whereDate('holiday_date', '>=', $today)
            ->orderBy('holiday_date')
            ->limit(5)
            ->get();

        // Employee totals
        $totalInstructors = Instructor::count();
        $totalStaff = StaffMember::count();

        return view('dashboard', [
            // Instructor statistics
            'totalInstructors' => $totalInstructors,
            'activeInstructors' => Instructor::where('status', 'active')->count(),
            'inactiveInstructors' => Instructor::where('status', 'inactive')->count(),

            // Staff statistics
            'totalStaff' => $totalStaff,
            'activeStaff' => StaffMember::where('status', 'active')->count(),
            'inactiveStaff' => StaffMember::where('status', 'inactive')->count(),

            // Combined employee statistics
            'totalEmployees' => $totalInstructors + $totalStaff,

            // Today's attendance
            'todayPresent' => (int) $attendanceStats->get('present', 0),
            'todayAbsent' => (int) $attendanceStats->get('absent', 0),
            'todayLate' => (int) $attendanceStats->get('late', 0),
            'todayHalfDay' => (int) $attendanceStats->get('half_day', 0),
            'todayOnLeave' => (int) $attendanceStats->get('on_leave', 0),

            // Leave statistics
            'pendingLeaves' => (int) $leaveStats->get('pending', 0),
            'approvedLeaves' => (int) $leaveStats->get('approved', 0),
            'rejectedLeaves' => (int) $leaveStats->get('rejected', 0),

            // Holiday statistics
            'upcomingHolidays' => $upcomingHolidays,
            'totalHolidays' => AttendanceHoliday::count(),

            // Existing dashboard data
            'departmentStats' => $departmentStats,
            'recentInstructors' => Instructor::latest()->limit(5)->get(),
        ]);
    }

    // Admin and Finance can view instructor records.
    public function index(Request $request): View
    {
        $query = Instructor::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department', $request->input('department'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('instructors.index', [
            'instructors' => $query->orderBy('name')
                ->paginate(10)
                ->withQueryString(),

            'departments' => Instructor::query()
                ->select('department')
                ->distinct()
                ->orderBy('department')
                ->pluck('department'),
        ]);
    }

    // Only Admin can create instructor records.
    public function create(): View
    {
        abort_unless(
            auth()->user()?->role === 'admin',
            403,
            'Only administrators can create instructor records.'
        );

        return view('instructors.create');
    }

    // Only Admin can save instructor records.
    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            auth()->user()?->role === 'admin',
            403,
            'Only administrators can save instructor records.'
        );

        $data = $this->validatedData($request);
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store('instructors', 'public');

            if (!$photoPath) {
                return back()
                    ->withInput()
                    ->withErrors(['photo' => 'The photo could not be saved. Please try again.']);
            }

            $data['photo_path'] = $photoPath;
        }

        try {
            $instructor = Instructor::create($data);
        } catch (Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('instructors.show', $instructor)
            ->with('success', 'Instructor added successfully.');
    }

    // Admin and Finance can view individual instructor records.
    public function show(Instructor $instructor): View
    {
        return view('instructors.show', compact('instructor'));
    }

    // Only Admin can edit instructor records.
    public function edit(Instructor $instructor): View
    {
        abort_unless(
            auth()->user()?->role === 'admin',
            403,
            'Only administrators can edit instructor records.'
        );

        return view('instructors.edit', compact('instructor'));
    }

    // Only Admin can update instructor records.
    public function update(
        Request $request,
        Instructor $instructor
    ): RedirectResponse {

        abort_unless(
            auth()->user()?->role === 'admin',
            403,
            'Only administrators can update instructor records.'
        );

        $data = $this->validatedData($request, $instructor);
        $oldPhotoPath = $instructor->photo_path;
        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')
                ->store('instructors', 'public');

            if (!$newPhotoPath) {
                return back()
                    ->withInput()
                    ->withErrors(['photo' => 'The photo could not be saved. Please try again.']);
            }

            $data['photo_path'] = $newPhotoPath;
        }

        try {
            $instructor->update($data);
        } catch (Throwable $exception) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $exception;
        }

        // Delete the previous image only after the update succeeds.
        if ($newPhotoPath && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('instructors.show', $instructor)
            ->with('success', 'Instructor details updated successfully.');
    }

    // Only Admin can delete instructor records.
    public function destroy(Instructor $instructor): RedirectResponse
    {
        abort_unless(
            auth()->user()?->role === 'admin',
            403,
            'Only administrators can delete instructor records.'
        );

        $photoPath = $instructor->photo_path;

        $instructor->delete();

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()
            ->route('instructors.index')
            ->with('success', 'Instructor deleted successfully.');
    }

    private function validatedData(
        Request $request,
        ?Instructor $instructor = null
    ): array {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('instructors', 'email')->ignore($instructor),
            ],

            'phone' => [
                'nullable',
                'string',
                'regex:/^[0-9+().\-\s]{7,25}$/',
            ],

            'department' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'joining_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'phone.regex' => 'Enter a valid phone number.',
            'photo.image' => 'Please upload a valid image.',
            'photo.mimes' => 'The photo must be JPG, JPEG, PNG, or WEBP.',
            'photo.max' => 'The photo must not exceed 2 MB.',
        ]);
    }
}
