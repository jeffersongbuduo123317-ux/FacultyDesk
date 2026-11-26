<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Instructor;
use App\Models\StaffMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmployeeAccountController extends Controller
{
    /**
     * Display employee account management.
     */
    public function index(Request $request)
    {
        $this->authorizeManagement($request);

        $instructors = Instructor::with('user')
            ->orderBy('name')
            ->get();

        $staffMembers = StaffMember::with('user')
            ->orderBy('name')
            ->get();

        $availableUsers = User::where('role', 'user')
            ->whereDoesntHave('instructor')
            ->whereDoesntHave('staffMember')
            ->orderBy('name')
            ->get();

        return view('employee_accounts.index', compact(
            'instructors',
            'staffMembers',
            'availableUsers'
        ));
    }

    /**
     * Create a new login account and link it to an employee.
     */
    public function store(Request $request)
    {
        $this->authorizeManagement($request);

        $validated = $request->validate([
            'employee_type' => [
                'required',
                Rule::in(['instructor', 'staff']),
            ],
            'employee_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        DB::transaction(function () use ($validated) {

            if ($validated['employee_type'] === 'instructor') {
                $employee = Instructor::whereKey($validated['employee_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $role = 'instructor';
            } else {
                $employee = StaffMember::whereKey($validated['employee_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $role = 'staff';
            }

            if ($employee->user_id !== null) {
                throw ValidationException::withMessages([
                    'employee_id' => 'This employee already has a login account.',
                ]);
            }

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            // Role is deliberately assigned separately from mass assignment.
            $user->role = $role;
            $user->save();

            $employee->user_id = $user->id;
            $employee->save();
        });

        return redirect()
            ->route('employee-accounts.index')
            ->with('success', 'Employee login account created and linked successfully.');
    }

    /**
     * Link an existing login account to an employee.
     */
    public function link(Request $request)
    {
        $this->authorizeManagement($request);

        $validated = $request->validate([
            'employee_type' => [
                'required',
                Rule::in(['instructor', 'staff']),
            ],
            'employee_id' => ['required', 'integer'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        DB::transaction(function () use ($validated) {

            // Lock the user row to serialize competing account assignments.
            $user = User::whereKey($validated['user_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($user->role !== 'user') {
                throw ValidationException::withMessages([
                    'user_id' => 'Only an unassigned standard user account can be linked.',
                ]);
            }

            // Check both employee tables to prevent cross-table duplication.
            if (
                Instructor::where('user_id', $user->id)->exists() ||
                StaffMember::where('user_id', $user->id)->exists()
            ) {
                throw ValidationException::withMessages([
                    'user_id' => 'This account is already linked to an employee.',
                ]);
            }

            if ($validated['employee_type'] === 'instructor') {
                $employee = Instructor::whereKey($validated['employee_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $role = 'instructor';
            } else {
                $employee = StaffMember::whereKey($validated['employee_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $role = 'staff';
            }

            if ($employee->user_id !== null) {
                throw ValidationException::withMessages([
                    'employee_id' => 'This employee already has a login account.',
                ]);
            }

            $employee->user_id = $user->id;
            $employee->save();

            $user->role = $role;
            $user->save();
        });

        return redirect()
            ->route('employee-accounts.index')
            ->with('success', 'Existing login account linked successfully.');
    }

    /**
     * Restrict account management to administrators and finance staff.
     */
    private function authorizeManagement(Request $request): void
    {
        abort_unless(
            $request->user() &&
            in_array($request->user()->role, ['admin', 'finance'], true),
            403,
            'You are not authorized to manage employee accounts.'
        );
    }
}
