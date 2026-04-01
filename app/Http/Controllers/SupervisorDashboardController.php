<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Trainee;
use App\Models\TimeLog;
use App\Models\TraineesAssignment;
use App\Models\Task;

class SupervisorDashboardController extends Controller
{
    public function index()
    {
        $supervisor = auth()->user();

        $traineeIds      = TraineesAssignment::where('user_id', $supervisor->id)->pluck('trainee_id');
        $myTraineesCount = $traineeIds->count();
        $presentToday    = TimeLog::whereDate('date', today())
            ->whereIn('trainee_id', $traineeIds)
            ->distinct()
            ->count('trainee_id');

        $tasksCompleted = Task::where('assign_by_user', $supervisor->id)
            ->where('status', 'completed')
            ->count();
        $tasksTotal = Task::where('assign_by_user', $supervisor->id)->count();

        $pendingTasks = Task::where('assign_by_user', $supervisor->id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->with('assignedTrainees')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($t) => [
                'id'        => $t->id,
                'title'     => $t->task,
                'priority'  => $t->priority,
                'status'    => $t->status,
                'deadline'  => $t->deadline,
                'assignees' => $t->assignedTrainees->map(fn($tr) => trim("{$tr->first_name} {$tr->middle_name} {$tr->last_name}"))->join(', ') ?: 'Unassigned',
            ]);


        $completedTasks = Task::where('assign_by_user', $supervisor->id)
            ->where('status', 'completed')
            ->with('assignedTrainees')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($t) => [
                'id'        => $t->id,
                'title'     => $t->task,
                'priority'  => $t->priority,
                'status'    => $t->status,
                'deadline'  => $t->deadline,
                'assignees' => $t->assignedTrainees->map(fn($tr) => trim("{$tr->first_name} {$tr->middle_name} {$tr->last_name}"))->join(', ') ?: 'Unassigned',
            ]);

        return Inertia::render('Supervisor/SupervisorDashboard', [
            'teamStats' => [
                [
                    'name'  => 'Team Present Today',
                    'value' => "{$presentToday} / {$myTraineesCount}",
                    'icon'  => 'UsersIcon',
                ],
                [
                    'name'  => 'My Trainees',
                    'value' => $myTraineesCount,
                    'icon'  => 'ClipboardCheckIcon',
                ],
                [
                    'name'  => 'Tasks Completed',
                    'value' => "{$tasksCompleted} / {$tasksTotal}",
                    'icon'  => 'CheckCircleIcon',
                ],
            ],
            'pendingTasks'   => $pendingTasks,
            'completedTasks' => $completedTasks,
        ]);
    }
}