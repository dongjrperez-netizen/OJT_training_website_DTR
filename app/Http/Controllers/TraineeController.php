<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Trainee;
use App\Models\TraineesAssignment;
use Illuminate\Support\Facades\Hash;
class TraineeController extends Controller
{
   public function index()
    {
        $trainees = Trainee::with('documents')->orderBy('created_at', 'desc')->get();

        return Inertia::render('InternRequest/index', [
            'trainees' => $trainees
        ]);
    }


    public function show(Trainee $trainee)
    {
        $trainee->load(['documents', 'assignment.supervisor.department']);

        $supervisor = optional($trainee->assignment)->supervisor;

    
        $supervisors = \App\Models\User::with('department')
            ->whereHas('roles', fn($q) => $q->where('name', 'Supervisor'))
            ->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'department' => $u->department?->name ?? 'Unassigned',
            ]);

        return Inertia::render('InternRequest/show', [
            'trainee' => $trainee,
            'supervisor' => $supervisor ? [
                'id' => $supervisor->id,
                'name' => $supervisor->name,
                'department' => $supervisor->department?->name,
            ] : null,
            'supervisors' => $supervisors,
        ]);
    }


   public function createAccount(Request $request)
    {
        $request->validate([
            'trainee_id'    => 'required|exists:trainees,id',
            'supervisor_id' => 'required|exists:users,id',
            'password'      => 'required|string|min:8|confirmed',
        ]);

        TraineesAssignment::updateOrCreate(
            ['trainee_id' => $request->trainee_id],
            ['user_id'    => $request->supervisor_id],
        );
        Trainee::findOrFail($request->trainee_id)->update([
            'password' => Hash::make($request->password),
            'status'   => 'active',
        ]);

        return redirect()->route('trainee.index')->with('message', 'Trainee account activated successfully!');
    }
}