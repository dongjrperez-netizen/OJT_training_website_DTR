<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Models\Task;
use App\Models\TaskImage;
use App\Models\Trainee;

class MyTaskController extends Controller
{
    public function index(Request $request)
    {
        $trainee = auth('trainee')->user();

        $tasks = Task::whereHas('assignedTrainees', function($query) use ($trainee) {
                $query->where('trainee_id', $trainee->id);
            })
            ->with(['assignedBy']) 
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
            ->with(['assignedBy', 'assignedTrainees', 'images'])
            ->findOrFail($id);

        return Inertia::render('Trainee/Mytask/show', [
            'task' => [
                'id'                => $task->id,
                'task'              => $task->task,
                'description'       => $task->description,
                'assign_by_user'    => $task->assignedBy?->name ?? '—',
                'deadline'          => $task->deadline,
                'priority'          => $task->priority,
                'status'            => $task->status,
                'revision_note'     => $task->revision_note,
                'link'              => $task->link,
                'created_at'        => $task->created_at->format('l, F d, Y'),
                'assigned_trainees' => $task->assignedTrainees->map(fn($tr) => [
                    'id'   => $tr->id,
                    'name' => $tr->name,
                ]),
                'reference_images' => $task->images
                    ->filter(fn($img) => $img->current_image !== null)
                    ->map(fn($img) => [
                        'id'                => $img->id,
                        'current_image_url' => $img->current_image_url,
                    ])
                    ->values(),
                'my_outputs' => $task->images
                    ->filter(fn($img) => $img->present_image !== null)
                    ->map(fn($img) => [
                        'id'                => $img->id,
                        'present_image_url' => $img->present_image_url,
                    ])
                    ->values(),
            ]
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $trainee = auth('trainee')->user();
        
        $task = Task::whereHas('assignedTrainees', function($query) use ($trainee) {
            $query->where('trainee_id', $trainee->id);
        })->findOrFail($id);

        $request->validate(['status' => 'required|in:pending,in_progress,checking']);
        $task->update(['status' => $request->status]);

        return redirect()->route('mytask.show', $id)->with('success', 'Status updated!');
    }

    public function updateLink(Request $request, $id)
    {
        $trainee = auth('trainee')->user();
        
        $task = Task::whereHas('assignedTrainees', function($query) use ($trainee) {
            $query->where('trainee_id', $trainee->id);
        })->findOrFail($id);

        $request->validate(['link' => 'nullable|url|max:2048']);
        $task->update(['link' => $request->link]);

        return redirect()->route('mytask.show', $id)->with('success', 'Output link updated!');
    }

    public function uploadOutput(Request $request, $id)
    {
        $trainee = auth('trainee')->user();
        
        $task = Task::whereHas('assignedTrainees', function($query) use ($trainee) {
            $query->where('trainee_id', $trainee->id);
        })->findOrFail($id);

        $request->validate([
            'output_images'   => 'required|array|max:10',
            'output_images.*' => 'file|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $dir = public_path("images/tasks/{$task->id}/output");
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        foreach ($request->file('output_images') as $file) {
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            TaskImage::create([
                'task_id'       => $task->id,
                'current_image' => null,
                'present_image' => "images/tasks/{$task->id}/output/{$filename}",
            ]);
        }

        return redirect()->route('mytask.show', $id)->with('success', 'Output uploaded!');
    }

    public function deleteOutput($imageId)
    {
        $trainee = auth('trainee')->user();
        
        $image = TaskImage::whereHas('task.assignedTrainees', function($query) use ($trainee) {
            $query->where('trainee_id', $trainee->id);
        })->findOrFail($imageId);

        if ($image->present_image) {
            $fullPath = public_path($image->present_image);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        $image->delete();

        return redirect()->back()->with('success', 'Output image deleted!');
    }
}