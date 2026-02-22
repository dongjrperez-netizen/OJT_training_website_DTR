<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Privilege;

class PrivilegeController extends Controller
{
    public function index(Request $request)
    {
        abort_if(!$request->user()->hasPrivilege('Privileges'), 403);
        $privileges = Privilege::latest()->paginate(10);

        return Inertia::render('Privilege/index', [
            'items' => $privileges,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255|unique:privileges,name',
            'role'    => 'required|string|max:255',
            'actions' => 'required|string|max:255',
        ]);

        Privilege::create([
            'name'    => $request->name,
            'role'    => $request->role,
            'actions' => $request->actions,
        ]);

        return back()->with('success', 'Privilege added successfully');
    }

    public function update(Request $request, Privilege $privilege)
    {
        $request->validate([
            'name'    => 'required|string|max:255|unique:privileges,name,' . $privilege->id,
            'role'    => 'required|string|max:255',
            'actions' => 'required|string|max:255',
        ]);

        $privilege->update([
            'name'    => $request->name,
            'role'    => $request->role,
            'actions' => $request->actions,
        ]);

        return back()->with('success', 'Privilege updated successfully');
    }

    public function destroy(Privilege $privilege)
    {
        $privilege->delete();
        return back()->with('success', 'Privilege deleted successfully');
    }
}