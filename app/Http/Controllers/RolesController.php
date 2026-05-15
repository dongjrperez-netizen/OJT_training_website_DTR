<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Privilege;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RolesController extends Controller
{
    public function index(Request $request)
    {

        abort_if(!$request->user()->hasPrivilege('Roles'), 403);
        $roles = Role::with('privileges')->get();
        return Inertia::render('Roles/index', [
            'roles' => $roles
        ]);
    }

    public function create()
    {
        $privileges = Privilege::all();
        return Inertia::render('Roles/create', [
            'privileges' => $privileges
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'privileges' => 'required|array',
            'privileges.*' => 'exists:privileges,id'
        ]);

        $role = Role::create([
            'name' => $validated['role_name'],
            'description' => $validated['description'] ?? ''
        ]);
        
        $role->privileges()->attach($validated['privileges']);

        return redirect()->route('roles.index')->with('success', 'Role created successfully!');
    }

    public function edit(Role $role)
    {
        return Inertia::render('Roles/edit', [
            'role'       => $role->load('privileges'),
            'privileges' => Privilege::where('role', strtolower($role->name))->get(),
        ]);
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'role_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'privileges' => 'required|array',
            'privileges.*' => 'exists:privileges,id'
        ]);

        $role->update([
            'name' => $validated['role_name'],
            'description' => $validated['description']
        ]);

        $role->privileges()->sync($validated['privileges']);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully!');
    }

    public function destroy(Role $role)
    {
        $role->users()->detach();
        $role->privileges()->detach();
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully!');
    }


}