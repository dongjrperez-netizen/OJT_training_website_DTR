<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\AssignTaskTo;
use App\Models\Task;
use App\Models\TaskImage;
use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Inertia\Inertia;

class SupervisorTaskController extends Controller
{
    // -------------------------------------------------------------------------
    // Index
    // -------------------------------------------------------------------------

    public function index()
    {
        $task = Task::with(['assignedTrainees', 'assignedBy', 'images'])
            ->where('assign_by_user', auth()->id())
            ->latest()
            ->get()
            ->map(fn($t) => [
                'id'                => $t->id,
                'task'              => $t->task,
                'description'       => $t->description,
                'assigned_trainees' => $t->assignedTrainees->map(fn($tr) => [
                    'id'   => $tr->id,
                    'name' => trim("{$tr->first_name} {$tr->middle_name} {$tr->last_name}"),
                ]),
                'assign_by_user' => $t->assignedBy?->name ?? '—',
                'priority'       => $t->priority,
                'deadline'       => $t->deadline,
                'link'           => $t->link,
                'status'         => $t->status,
                // Each row: supervisor's brief image + trainee's output image
                'images'         => $t->images->map(fn($img) => [
                    'id'                => $img->id,
                    'current_image_url' => $img->current_image_url,
                    'present_image_url' => $img->present_image_url,
                ]),
            ]);

        $trainees = Trainee::where('status', 'active')
            ->whereHas('assignment', fn($q) => $q->where('user_id', auth()->id()))
            ->get()
            ->map(fn($t) => [
                'id'   => $t->id,
                'name' => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
            ]);

        return Inertia::render('Supervisor/TraineeTask/index', [
            'task'     => $task,
            'trainees' => $trainees,
        ]);
    }

    // -------------------------------------------------------------------------
    // Create
    // -------------------------------------------------------------------------

    public function create()
    {
        $trainees = Trainee::where('status', 'active')
            ->whereHas('assignment', fn($q) => $q->where('user_id', auth()->id()))
            ->get()
            ->map(fn($t) => [
                'id'   => $t->id,
                'name' => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
            ]);

        return Inertia::render('Supervisor/TraineeTask/create', [
            'trainees' => $trainees,
        ]);
    }

    // -------------------------------------------------------------------------
    // Store — supervisor uploads current_image(s) only
    // -------------------------------------------------------------------------

    public function store(Request $request)
    {
        abort_if(
            ! $request->user()->roles()->whereHas('privileges', fn($q) => $q->where('name', 'Add Task'))->exists(),
            403,
            'You do not have permission to create a task.'
        );

        $validated = $request->validate([
            'task'          => 'required|string|max:255',
            'description'   => 'required|string',
            'trainee_ids'   => 'nullable|array',
            'trainee_ids.*' => 'exists:trainees,id',
            'priority'      => 'required|in:low,medium,high,critical',
            'deadline'      => 'required|date',
            'link'          => 'nullable|url|max:2048',
            // Supervisor uploads reference/brief images → stored in current_image
            'images'        => 'nullable|array|max:10',
            'images.*'      => 'file|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $task = Task::create([
            'task'           => $validated['task'],
            'description'    => $validated['description'],
            'assign_by_user' => auth()->id(),
            'priority'       => $validated['priority'],
            'deadline'       => $validated['deadline'],
            'link'           => $validated['link'] ?? null,
            'status'         => 'pending',
        ]);

        $this->syncTrainees($task, $validated['trainee_ids'] ?? []);
        $this->storeCurrentImages($task, $request->file('images') ?? []);

        return redirect()->route('task.index')->with('success', 'Task created successfully.');
    }

    // -------------------------------------------------------------------------
    // Show
    // -------------------------------------------------------------------------

    public function show(Task $task)
    {
        $task->load(['assignedTrainees', 'assignedBy', 'images']);

        return Inertia::render('Supervisor/TraineeTask/show', [
            'task' => [
                'id'                => $task->id,
                'task'              => $task->task,
                'description'       => $task->description,
                'assigned_trainees' => $task->assignedTrainees->map(fn($tr) => [
                    'id'   => $tr->id,
                    'name' => trim("{$tr->first_name} {$tr->middle_name} {$tr->last_name}"),
                ]),
                'assign_by_user' => $task->assignedBy?->name ?? '—',
                'priority'       => $task->priority,
                'deadline'       => $task->deadline,
                'link'           => $task->link,
                'status'         => $task->status,
                'revision_note'  => $task->revision_note,
                'created_at'     => $task->created_at->format('l, F d, Y'),
                'link'           => $task->link,
                'reference_images' => $task->images
                    ->filter(fn($img) => $img->current_image !== null)
                    ->map(fn($img) => [
                        'id'                => $img->id,
                        'current_image_url' => $img->current_image_url,
                    ])
                    ->values(),
                'trainee_outputs' => $task->images
                    ->filter(fn($img) => $img->present_image !== null)
                    ->map(fn($img) => [
                        'id'                => $img->id,
                        'present_image_url' => $img->present_image_url,
                    ])
                    ->values(),
            ],
        ]);
    }

    // -------------------------------------------------------------------------
    // Edit
    // -------------------------------------------------------------------------

    public function edit(Task $task)
    {
        $task->load(['assignedTrainees', 'images']);

        $trainees = Trainee::where('status', 'active')
            ->whereHas('assignment', fn($q) => $q->where('user_id', auth()->id()))
            ->get()
            ->map(fn($t) => [
                'id'   => $t->id,
                'name' => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
            ]);

        return Inertia::render('Supervisor/TraineeTask/edit', [
            'task' => [
                'id'                => $task->id,
                'task'              => $task->task,
                'description'       => $task->description,
                'assigned_trainees' => $task->assignedTrainees->map(fn($t) => [
                    'id'   => $t->id,
                    'name' => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
                ]),
                'priority' => $task->priority,
                'deadline' => $task->deadline,
                'link'     => $task->link,
                'status'   => $task->status,
                'images' => $task->images
                    ->filter(fn($img) => $img->current_image !== null)
                    ->map(function ($img) {
                        return [
                            'id'            => $img->id,
                            'url'           => $img->current_image_url,
                            'original_name' => basename($img->current_image),
                            'size'          => file_exists(public_path($img->current_image))
                                                ? filesize(public_path($img->current_image))
                                                : 0,
                        ];
                    })
                    ->values(),
            ],
            'trainees' => $trainees,
        ]);
    }

    // -------------------------------------------------------------------------
    // Update — supervisor can add more current_images or delete existing rows
    // -------------------------------------------------------------------------

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'task'                => 'required|string|max:255',
            'description'         => 'required|string',
            'trainee_ids'         => 'nullable|array',
            'trainee_ids.*'       => 'exists:trainees,id',
            'priority'            => 'required|in:low,medium,high,critical',
            'deadline'            => 'required|date',
            'link'                => 'nullable|url|max:2048',
            'status'              => 'required|in:pending,in_progress,checking,completed,revision',
            'images'              => 'nullable|array|max:10',
            'images.*'            => 'file|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'deleted_image_ids'   => 'nullable|array',
            'deleted_image_ids.*' => 'exists:task_images,id',
        ]);

        $task->update([
            'task'           => $validated['task'],
            'description'    => $validated['description'],
            'assign_by_user' => auth()->id(),
            'priority'       => $validated['priority'],
            'deadline'       => $validated['deadline'],
            'link'           => $validated['link'] ?? null,
            'status'         => $validated['status'],
        ]);

        $this->syncTrainees($task, $validated['trainee_ids'] ?? []);
        $this->deleteImageRows($task, $validated['deleted_image_ids'] ?? []);
        $this->storeCurrentImages($task, $request->file('images') ?? []);

        return redirect()->route('task.index')->with('success', 'Task updated successfully.');
    }

    // -------------------------------------------------------------------------
    // Delete a single image row (AJAX — called from edit page)
    // -------------------------------------------------------------------------

    public function destroyImage(TaskImage $taskImage)
    {
        abort_if($taskImage->task->assign_by_user !== auth()->id(), 403);

        $this->deleteFilesForRow($taskImage);
        $taskImage->delete();

        return response()->json(['message' => 'Image deleted.']);
    }

    // -------------------------------------------------------------------------
    // Destroy task
    // -------------------------------------------------------------------------

    public function destroy(Task $task)
    {
        foreach ($task->images as $image) {
            $this->deleteFilesForRow($image);
        }

        $task->delete();

        return redirect()->route('task.index')->with('success', 'Task deleted successfully.');
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    private function syncTrainees(Task $task, array $traineeIds): void
    {
        AssignTaskTo::where('task_id', $task->id)->delete();

        foreach ($traineeIds as $traineeId) {
            AssignTaskTo::create([
                'task_id'    => $task->id,
                'trainee_id' => $traineeId,
            ]);
        }
    }

    /**
     * Supervisor uploads → stored in current_image column.
     * Each file gets its own row; present_image stays null until trainee fills it.
     */
    private function storeCurrentImages(Task $task, array $files): void
    {
        $dir = public_path("images/tasks/{$task->id}/current");

        if (! File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        foreach ($files as $file) {
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            TaskImage::create([
                'task_id'       => $task->id,
                'current_image' => "images/tasks/{$task->id}/current/{$filename}",
                'present_image' => null, // trainee fills this later
            ]);
        }
    }

    /**
     * Delete both physical files (current + present) for a row, then let caller
     * decide whether to delete the DB row or just null out a column.
     */
    private function deleteFilesForRow(TaskImage $image): void
    {
        foreach ([$image->current_image, $image->present_image] as $path) {
            if ($path) {
                $full = public_path($path);
                if (File::exists($full)) {
                    File::delete($full);
                }
            }
        }
    }

    private function deleteImageRows(Task $task, array $imageIds): void
    {
        if (empty($imageIds)) return;

        $images = TaskImage::where('task_id', $task->id)
            ->whereIn('id', $imageIds)
            ->get();

        foreach ($images as $image) {
            $this->deleteFilesForRow($image);
            $image->delete();
        }
    }
}