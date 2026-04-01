<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trainee;
use App\Models\TraineesAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminTraineeController extends Controller
{
    public function index()
    {
        $trainees = Trainee::with(['department', 'assignment.supervisor'])
            ->get()
            ->map(fn($trainee) => [
                'id'           => $trainee->id,
                'first_name'   => $trainee->first_name,
                'last_name'    => $trainee->last_name,
                'middle_name'  => $trainee->middle_name,
                'full_name'    => trim("{$trainee->first_name} {$trainee->middle_name} {$trainee->last_name}"),
                'email'        => $trainee->email,
                'phone'        => $trainee->phonenumber,
                'gender'       => $trainee->gender,
                'school'       => $trainee->school,
                'school_id'    => $trainee->school_id,
                'course'       => $trainee->course,
                'ojt_hours'    => $trainee->ojt_hours,
                'address'      => $trainee->address,
                'status'       => $trainee->status,
                'department'   => $trainee->department?->name,
                'supervisor'   => $trainee->assignment?->supervisor?->name,
            ]);

        return Inertia::render('Admin/Trainees/index', [
            'trainees' => $trainees,
        ]);
    }

    public function show(Trainee $trainee)
    {
        $trainee->load(['department', 'documents', 'assignment.supervisor.department']);

        // Get supervisors from the same department as the trainee
        $supervisors = User::with('department')
            ->where('dept_id', $trainee->dept_id)
            ->whereHas('roles', fn($q) => $q->where('name', 'Supervisor'))
            ->get()
            ->map(fn($u) => [
                'id'         => $u->id,
                'name'       => $u->name,
                'department' => $u->department?->name,
            ]);

        return Inertia::render('Admin/Trainees/show', [
            'trainee' => [
                'id'           => $trainee->id,
                'first_name'   => $trainee->first_name,
                'last_name'    => $trainee->last_name,
                'middle_name'  => $trainee->middle_name,
                'full_name'    => trim("{$trainee->first_name} {$trainee->middle_name} {$trainee->last_name}"),
                'email'        => $trainee->email,
                'phone'        => $trainee->phonenumber,
                'gender'       => $trainee->gender,
                'school'       => $trainee->school,
                'school_id'    => $trainee->school_id,
                'course'       => $trainee->course,
                'ojt_hours'    => $trainee->ojt_hours,
                'address'      => $trainee->address,
                'status'       => $trainee->status,
                'department'   => [
                    'id'   => $trainee->department?->id,
                    'name' => $trainee->department?->name,
                ],
                'supervisor'   => $trainee->assignment?->supervisor ? [
                    'id'         => $trainee->assignment->supervisor->id,
                    'name'       => $trainee->assignment->supervisor->name,
                    'department' => $trainee->assignment->supervisor->department?->name,
                ] : null,
                'documents'    => $trainee->documents,
            ],
            'supervisors' => $supervisors,
        ]);
    }

    public function approve(Request $request)
    {
        $request->validate([
            'trainee_id'    => 'required|exists:trainees,id',
            'supervisor_id' => 'required|exists:users,id',
        ]);

        $trainee = Trainee::findOrFail($request->trainee_id);

        // Verify supervisor is from the same department
        $supervisor = User::findOrFail($request->supervisor_id);
        if ($supervisor->dept_id !== $trainee->dept_id) {
            return back()->withErrors(['error' => 'Supervisor must be from the same department as the trainee.']);
        }

        // Create or update assignment
        TraineesAssignment::updateOrCreate(
            ['trainee_id' => $request->trainee_id],
            ['user_id'    => $request->supervisor_id]
        );

        // Update trainee status to active
        $trainee->update(['status' => 'active']);

        return redirect()->route('admin.trainees.index')->with('success', 'Trainee account approved and assigned successfully!');
    }
}
