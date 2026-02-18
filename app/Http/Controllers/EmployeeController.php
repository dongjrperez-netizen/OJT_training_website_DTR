<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\UserPrivilege;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::with('roles', 'department')
            ->latest()
            ->get()
            ->map(function ($user) {
                $role = $user->roles->first();
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $role ? $role->name : null,
                    'role_id' => $role ? $role->id : null,
                    'dept_id' => $user->dept_id,
                    'department' => $user->department ? $user->department->name : null,
                ];
            })
            ->values();

        $roles = Role::all();
        $departments = Department::all();

        return Inertia::render('Employees/employee', [
            'employees' => $employees,
            'roles' => $roles,
            'departments' => $departments,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id' => 'required|exists:roles,id',
            'dept_id' => 'nullable|exists:departments,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'dept_id' => $validated['dept_id'] ?? null,
        ]);

        UserPrivilege::create([
            'user_id' => $user->id,
            'role_id' => $validated['role_id'],
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $employee->id,
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role_id' => 'required|exists:roles,id',
            'dept_id' => 'nullable|exists:departments,id',
        ]);

        $employee->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'dept_id' => $validated['dept_id'] ?? null,
        ]);

        if (!empty($validated['password'])) {
            $employee->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        UserPrivilege::where('user_id', $employee->id)->delete();

        UserPrivilege::create([
            'user_id' => $employee->id,
            'role_id' => $validated['role_id'],
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(User $employee)
    {
        UserPrivilege::where('user_id', $employee->id)->delete();
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}