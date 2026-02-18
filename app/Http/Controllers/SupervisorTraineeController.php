<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\TraineesAssignment;
use Illuminate\Support\Facades\Auth;

class SupervisorTraineeController extends Controller
{
    public function index()
    {
        $trainees = TraineesAssignment::with('trainee.documents')
            ->where('user_id', Auth::id())
            ->get()
            ->map(fn($assignment) => [
                'id'      => $assignment->trainee->id,
                'name'    => $assignment->trainee->name,
                'email'   => $assignment->trainee->email,
                'school'  => $assignment->trainee->school,
                'address' => $assignment->trainee->address,
                'status'  => $assignment->trainee->status,
            ])
            ->values();

        return Inertia::render('Supervisor/SupervisorTrainee/index', [
            'trainees' => $trainees,
        ]);
    }
}