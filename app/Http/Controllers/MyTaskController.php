<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Task;
use App\Models\Trainee;

class MyTaskController extends Controller
{
     public function index(Request $request)
    {
      
        $trainee = auth('trainee')->user();
        $task = Task::with(['trainee', 'assignedBy'])
            ->where('assign_to_user', $trainee->id)
            ->latest()
            ->get()
            ->map(fn($t) => [
                'id'             => $t->id,
                'task'           => $t->task,
                'description'    => $t->description,
                'assign_by_user' => $t->assignedBy?->name ?? '—',
                'status'         => $t->status,
            ]);

        return Inertia::render('Trainee/Mytask/index', [
            'task' => $task,
        ]);
    }
}




