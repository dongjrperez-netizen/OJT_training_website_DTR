<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Task;
use App\Models\Trainee;
use App\Models\AssignTaskTo;

class AdminTaskController extends Controller
{

    public function index()
    {
        $task = Task::with(['assignedTrainees', 'assignedBy'])->latest()->get()->map(fn($t) => [
            'id'              => $t->id,
            'task'            => $t->task,
            'description'     => $t->description,
            'assigned_trainees' => $t->assignedTrainees->map(fn($tr) => [
                'id'   => $tr->id,
                'name' => trim("{$tr->first_name} {$tr->middle_name} {$tr->last_name}"),
            ]),
            'assign_by_user'  => $t->assignedBy?->name ?? '—',
            'priority'        => $t->priority,
            'deadline'        => $t->deadline,
            'status'          => $t->status,
        ]);

        $trainees = Trainee::where('status', 'active')
            ->get()
            ->map(fn($t) => [
                'id'   => $t->id,
                'name' => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
            ]);

        return Inertia::render('Admin/TraineeTask/index', [
            'task'     => $task,
            'trainees' => $trainees,
        ]);
    }
    public function show($id)
    {
        $task = Task::with(['assignedTrainees', 'assignedBy'])->findOrFail($id);

        $taskData = [
            'id'                 => $task->id,
            'task'               => $task->task,
            'description'        => $task->description,
            'assigned_trainees'  => $task->assignedTrainees->map(fn($tr) => [
                'id'   => $tr->id,
                'name' => trim("{$tr->first_name} {$tr->middle_name} {$tr->last_name}"),
            ]),
            'assign_by_user'     => $task->assignedBy?->name ?? '—',
            'priority'           => $task->priority,
            'deadline'           => $task->deadline,
            'status'             => $task->status,
            'created_at'         => $task->created_at->format('M d, Y'),
        ];

        return Inertia::render('Admin/TraineeTask/show', [
            'task' => $taskData,
        ]);
    }
    
}