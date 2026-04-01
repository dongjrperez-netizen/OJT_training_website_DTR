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
        $trainees = Trainee::with('assignment.supervisor.department')
            ->get()
            ->map(fn($t) => [
                'id'         => $t->id,
                'name'       => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
                'email'      => $t->email,
                'school'     => $t->school,
                'address'    => $t->address,
                'status'     => $t->status,
                'department' => $t->assignment?->supervisor?->department?->name ?? '—',
            ]);

        return Inertia::render('InternRequest/index', [
            'trainees' => $trainees,
        ]);
    }



    public function createAccount(Request $request)
    {
        $request->validate([
            'trainee_id'    => 'required|exists:trainees,id',
            'supervisor_id' => 'required|exists:users,id',
        ]);

        TraineesAssignment::updateOrCreate(
            ['trainee_id' => $request->trainee_id],
            ['user_id'    => $request->supervisor_id],
        );

        Trainee::findOrFail($request->trainee_id)->update([
            'status' => 'active',
        ]);

        return redirect()->route('trainee.index')->with('message', 'Trainee account approved successfully!');
    }
}