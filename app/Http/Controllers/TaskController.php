<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Task;
use App\Models\Trainee;
use App\Models\AssignTaskTo;

class TaskController extends Controller
{
    public function index()
    {
        $task = Task::with(['assignedTrainees', 'assignedBy'])->latest()->get()->map(fn($t) => [
            'id'              => $t->id,
            'task'            => $t->task,
            'description'     => $t->description,
            'assigned_trainees' => $t->assignedTrainees->map(fn($tr) => [
                'id'   => $tr->id,
                'name' => $tr->name,
            ]),
            'assign_by_user'  => $t->assignedBy?->name ?? '—',
            'priority'        => $t->priority,
            'deadline'        => $t->deadline,
            'status'          => $t->status,
        ]);

        $trainees = Trainee::where('status', 'active')->get();

        return Inertia::render('Supervisor/TraineeTask/index', [
            'task'     => $task,
            'trainees' => $trainees,
        ]);
    }

    public function create()
    {
        $supervisorId = auth()->id();

        $trainees = Trainee::where('status', 'active')
            ->whereHas('assignment', fn($q) => $q->where('user_id', $supervisorId))
            ->get();

        return Inertia::render('Supervisor/TraineeTask/create', [
            'trainees' => $trainees,
        ]);
    }


    public function store(Request $request)
    {
        abort_if(!$request->user()->roles()->whereHas('privileges', function($q) {
            $q->where('name', 'Allow supervisor add task');
        })->exists(), 403, 'You do not have permission to create task.');

        $validated = $request->validate([
            'task'          => 'required|string|max:255',
            'description'   => 'required|string',
            'trainee_ids'   => 'nullable|array',
            'trainee_ids.*' => 'exists:trainees,id',
            'priority'      => 'required|in:low,medium,high,critical',
            'deadline'      => 'required|date',
        ]);

        $validated['assign_by_user'] = auth()->id();
        $validated['status'] = 'pending';

        $task = Task::create($validated);

        if (!empty($validated['trainee_ids'])) {
            foreach ($validated['trainee_ids'] as $traineeId) {
                AssignTaskTo::create([
                    'task_id'    => $task->id,
                    'trainee_id' => $traineeId,
                ]);
            }
        }

        return redirect()->route('task.index')->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        $supervisorId = auth()->id();

        $task->load('assignedTrainees');

        $trainees = Trainee::where('status', 'active')
            ->whereHas('assignment', fn($q) => $q->where('user_id', $supervisorId))
            ->get();

        return Inertia::render('Supervisor/TraineeTask/edit', [
            'task' => [
                'id'                => $task->id,
                'task'              => $task->task,
                'description'       => $task->description,
                'assigned_trainees' => $task->assignedTrainees->map(fn($t) => ['id' => $t->id, 'name' => $t->name]),
                'priority'          => $task->priority,
                'deadline'          => $task->deadline,
                'status'            => $task->status,
            ],
            'trainees' => $trainees,
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'task'             => 'required|string|max:255',
            'description'      => 'required|string',
            'trainee_ids'      => 'nullable|array',
            'trainee_ids.*'    => 'exists:trainees,id',
            'priority'         => 'required|in:low,medium,high,critical',
            'deadline'         => 'required|date',
            'status'           => 'required|in:pending,in_progress,completed',
        ]);

        $validated['assign_by_user'] = auth()->id();

        $task->update($validated);

        AssignTaskTo::where('task_id', $task->id)->delete();

        if (!empty($validated['trainee_ids'])) {
            foreach ($validated['trainee_ids'] as $traineeId) {
                AssignTaskTo::create([
                    'task_id'    => $task->id,
                    'trainee_id' => $traineeId,
                ]);
            }
        }

        return redirect()->route('task.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {

        $task->delete();
        return redirect()->route('task.index')->with('success', 'Task deleted successfully.');
    }

    //kani na function para sa admin side for view only 
    public function adminindex()
    {
        $task = Task::with(['assignedTrainees', 'assignedBy'])->latest()->get()->map(fn($t) => [
            'id'              => $t->id,
            'task'            => $t->task,
            'description'     => $t->description,
            'assigned_trainees' => $t->assignedTrainees->map(fn($tr) => [
                'id'   => $tr->id,
                'name' => $tr->name,
            ]),
            'assign_by_user'  => $t->assignedBy?->name ?? '—',
            'priority'        => $t->priority,
            'deadline'        => $t->deadline,
            'status'          => $t->status,
        ]);

        $trainees = Trainee::where('status', 'active')->get();

        return Inertia::render('Task/index', [
            'task'     => $task,
            'trainees' => $trainees,
        ]);
    }
}