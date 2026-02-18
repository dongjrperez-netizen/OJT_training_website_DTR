<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Privilege;
use Illuminate\Support\Str;

class PrivilegeController extends Controller
{
    public function index(Request $request)
    {
        abort_if(!$request->user()->hasPrivilege('view dashboard'), 403);
        $privileges = Privilege::latest()->paginate(10);

        return Inertia::render('Privilege/index', [
            'items' => $privileges,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:privileges,name',
            'description' => 'required|string|max:255|unique:privileges,description',
        ]);

        Privilege::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Privilege added successfully');
    }

    public function update(Request $request, Privilege $privilege)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $privilege->update($request->only('name', 'description'));

        return redirect()->back();
    }

    public function destroy(Privilege $privilege)
    {
        $privilege->delete();

        return redirect()->back();
    }
}
