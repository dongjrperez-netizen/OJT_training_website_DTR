<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Trainee;
use App\Models\TraineesAssignment;
use Illuminate\Support\Facades\Auth;

class SupervisorTraineeController extends Controller
{
    public function index()
    {
        $supervisor = Auth::user();
        
        // Get trainees from the same department that are either:
        // 1. Assigned to this supervisor
        // 2. Not assigned to anyone yet (pending)
        $trainees = Trainee::with(['department', 'assignment.supervisor'])
            ->where('dept_id', $supervisor->dept_id)
            ->where(function($query) use ($supervisor) {
                // Trainees assigned to this supervisor
                $query->whereHas('assignment', function($q) use ($supervisor) {
                    $q->where('user_id', $supervisor->id);
                })
                // OR trainees not assigned to anyone
                ->orWhereDoesntHave('assignment');
            })
            ->get()
            ->map(fn($trainee) => [
                'id'           => $trainee->id,
                'first_name'   => $trainee->first_name,
                'last_name'    => $trainee->last_name,
                'middle_name'  => $trainee->middle_name,
                'full_name'    => trim("{$trainee->first_name} {$trainee->middle_name} {$trainee->last_name}"),
                'name'         => trim("{$trainee->first_name} {$trainee->middle_name} {$trainee->last_name}"),
                'email'        => $trainee->email,
                'phone'        => $trainee->phonenumber,
                'school'       => $trainee->school,
                'course'       => $trainee->course,
                'address'      => $trainee->address,
                'status'       => $trainee->status,
                'supervisor'   => $trainee->assignment?->supervisor?->name,
                'is_assigned_to_me' => $trainee->assignment?->user_id === $supervisor->id,
            ]);

        return Inertia::render('Supervisor/SupervisorTrainee/index', [
            'trainees' => $trainees,
        ]);
    }

    public function show(Trainee $trainee)
    {
        $supervisor = Auth::user();
        
        // Verify trainee is from the same department
        if ($trainee->dept_id !== $supervisor->dept_id) {
            abort(403, 'Unauthorized access to this trainee.');
        }

        // Verify trainee is either assigned to this supervisor or unassigned
        $trainee->load('assignment');
        if ($trainee->assignment && $trainee->assignment->user_id !== $supervisor->id) {
            abort(403, 'This trainee is assigned to another supervisor.');
        }

        $trainee->load(['department', 'documents', 'assignment.supervisor.department']);

        return Inertia::render('Supervisor/SupervisorTrainee/show', [
            'trainee' => [
                'id'           => $trainee->id,
                'first_name'   => $trainee->first_name,
                'last_name'    => $trainee->last_name,
                'middle_name'  => $trainee->middle_name,
                'full_name'    => trim("{$trainee->first_name} {$trainee->middle_name} {$trainee->last_name}"),
                'name'         => trim("{$trainee->first_name} {$trainee->middle_name} {$trainee->last_name}"),
                'email'        => $trainee->email,
                'phone'        => $trainee->phonenumber,
                'phonenumber'  => $trainee->phonenumber,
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
                'is_assigned'  => $trainee->assignment !== null,
                'is_assigned_to_me' => $trainee->assignment?->user_id === $supervisor->id,
            ],
        ]);
    }

    public function accept(Request $request)
    {
        $request->validate([
            'trainee_id' => 'required|exists:trainees,id',
        ]);

        $supervisor = Auth::user();
        $trainee = Trainee::findOrFail($request->trainee_id);

        // Verify trainee is from the same department
        if ($trainee->dept_id !== $supervisor->dept_id) {
            return back()->withErrors(['error' => 'You can only accept trainees from your department.']);
        }

        // Verify trainee is not already assigned
        if ($trainee->assignment) {
            return back()->withErrors(['error' => 'This trainee is already assigned to a supervisor.']);
        }

        // Create assignment to current supervisor
        TraineesAssignment::create([
            'trainee_id' => $request->trainee_id,
            'user_id'    => $supervisor->id,
        ]);

        // Update trainee status to active
        $trainee->update(['status' => 'active']);

        return redirect()->route('supervisortrainee.index')->with('success', 'Trainee accepted and assigned to you successfully!');
    }
}