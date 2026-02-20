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

        // Query tasks through the relationship defined in Trainee model
        // We use whereHas or directly access the relationship
        $tasks = Task::whereHas('assignedTrainees', function($query) use ($trainee) {
                $query->where('trainee_id', $trainee->id);
            })
            ->with(['assignedBy']) // We don't need 'trainee' anymore as it's many-to-many
            ->latest()
            ->get()
            ->map(fn($t) => [
                'id'             => $t->id,
                'task'           => $t->task,
                'description'    => $t->description,
                'assign_by_user' => $t->assignedBy?->name ?? '—',
                'deadline'       => $t->deadline, 
                'priority'       => $t->priority,
                'status'         => $t->status,
                'created_at'     => $t->created_at->format('l, F d, Y'),
            ]);

        return Inertia::render('Trainee/Mytask/index', [
            'task' => $tasks,
        ]);
    }

    public function show($id)
    {
        $trainee = auth('trainee')->user();

        $task = Task::whereHas('assignedTrainees', function($query) use ($trainee) {
                $query->where('trainee_id', $trainee->id);
            })
            ->with(['assignedBy'])
            ->findOrFail($id);

        return Inertia::render('Trainee/Mytask/show', [
            'task' => [
                'id'             => $task->id,
                'task'           => $task->task,
                'description'    => $task->description,
                'assign_by_user' => $task->assignedBy?->name ?? '—',
                'deadline'       => $task->deadline,
                'priority'       => $task->priority,
                'status'         => $task->status,
                'created_at'     => $task->created_at->format('l, F d, Y'),
            ]
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $trainee = auth('trainee')->user();
        
        $task = Task::whereHas('assignedTrainees', function($query) use ($trainee) {
            $query->where('trainee_id', $trainee->id);
        })->findOrFail($id);

        $request->validate(['status' => 'required|in:pending,in_progress,completed']);
        $task->update(['status' => $request->status]);

        return redirect()->route('mytask.show', $id)->with('success', 'Status updated!');
    }
}