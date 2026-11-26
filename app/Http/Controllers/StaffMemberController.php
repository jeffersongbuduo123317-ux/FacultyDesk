<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StaffMemberController extends Controller
{
    public function index(Request $request)
    {
        $query = StaffMember::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $staffMembers = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = StaffMember::select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('staff.index', compact(
            'staffMembers',
            'departments'
        ));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code' => [
                'required',
                'string',
                'max:50',
                'unique:staff_members,employee_code',
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:staff_members,email',
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'department' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'joining_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')
                ->store('staff', 'public');
        }

        unset($validated['photo']);

        StaffMember::create($validated);

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member added successfully.');
    }

    public function show(StaffMember $staff)
    {
        $staff->load(['user', 'attendanceRecords', 'attendanceLeaves']);

        return view('staff.show', [
            'staffMember' => $staff,
        ]);
    }

    public function edit(StaffMember $staff)
    {
        return view('staff.edit', [
            'staffMember' => $staff,
        ]);
    }

    public function update(Request $request, StaffMember $staff)
    {
        $validated = $request->validate([
            'employee_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('staff_members', 'employee_code')
                    ->ignore($staff->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('staff_members', 'email')
                    ->ignore($staff->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'department' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'joining_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        unset($validated['photo']);

        $oldPhoto = $staff->photo_path;

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')
                ->store('staff', 'public');
        }

        $staff->update($validated);

        if (isset($validated['photo_path']) && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('staff.show', $staff)
            ->with('success', 'Staff information updated successfully.');
    }

    public function destroy(StaffMember $staff)
    {
        if (
            $staff->attendanceRecords()->exists() ||
            $staff->attendanceLeaves()->exists()
        ) {
            return redirect()
                ->route('staff.index')
                ->with(
                    'error',
                    'This staff member has attendance or leave records. Deactivate the staff member instead of deleting.'
                );
        }

        $photo = $staff->photo_path;

        $staff->delete();

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }
}
