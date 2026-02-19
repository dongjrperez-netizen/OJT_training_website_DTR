<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Task;
use App\Models\Trainee;

class TaskController extends Controller
{
    public function index()
    {
        $task = Task::with(['trainee', 'assignedBy'])->latest()->get()->map(fn($t) => [
            'id'             => $t->id,
            'task'           => $t->task,
            'description'    => $t->description,
            'assign_to_user' => $t->assign_to_user,
            'assign_by_user'      => $t->assignedBy?->name ?? '—',
            'priority'       => $t->priority,
            'deadline'       => $t->deadline,
            'status'         => $t->status,
        ]);
        $trainees = Trainee::where('status', 'active')->get();

        return Inertia::render('Task/index', [
            'task' => $task,
            'trainees' => $trainees,
        ]);

    }

    public function store(Request $request)
    {
        abort_if(!$request->user()->roles()->whereHas('privileges', function($q){
            $q->where('name', 'add task');
        })->exists(), 403, 'You do not have permission to create task.');

        $validated = $request->validate([
            'task' => 'required|string|max:255',
            'description' => 'required|string',
            'assign_to_user' => 'nullable|exists:trainees,id',
            'priority' => 'required|in:low,medium,high,critical',
            'deadline'       => 'required|date',
            'status' => 'required|in:pending,in_progress,completed',
        ]);
        $validated['assign_by_user'] = auth()->id(); 

        Task::create($validated);


        return redirect()->route('task.index')->with('success', 'task created successfully.');
    }

   public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'task' => 'required|string|max:255',
            'description' => 'required|string',
            'assign_to_user' => 'nullable|exists:trainees,id',
            'priority' => 'required|in:low,medium,high,critical',
            'deadline'       => 'required|date',
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $validated['assign_by_user'] = auth()->id(); 

        $task->update($validated);

        return redirect()->route('task.index')->with('success', 'Task updated successfully.');
    }


    public function destroy(Task $task)
    {
        abort_if(!auth()->user()->roles()->whereHas('privileges', function($q){
            $q->where('name', 'delete task');
        })->exists(), 403);

        $task->delete();
        return redirect()->route('task.index')->with('success', 'task deleted successfully.');
    }
}
