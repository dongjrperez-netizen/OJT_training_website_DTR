<?php

namespace App\Http\Controllers;

use App\Models\QrSession;
use App\Models\Trainee;
use App\Models\TimeLog;
use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class AdminDashboard extends Controller
{
    public function index()
    {
        $activeSession = QrSession::where('is_active', true)->first();

        $totalInterns      = Trainee::count();
        $presentToday      = TimeLog::whereDate('date', today())->distinct()->count('trainee_id');
        $pendingTasksCount = Task::whereIn('status', ['pending', 'in_progress'])->count();

        $pendingTasks = Task::whereIn('status', ['pending', 'in_progress'])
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
                'assignees' => $t->assignedTrainees?->map(fn($tr) => $tr->name)->join(', ') ?: 'Unassigned',
            ]);

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();

        // Only include logs where trainee exists and is active
        $topTrainees = TimeLog::with('trainee')
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->whereNotNull('morning_in')
            ->whereNotNull('morning_out')
            ->get()
            ->filter(fn($log) => $log->trainee !== null) // ← skip orphaned logs
            ->groupBy('trainee_id')
            ->map(function ($logs) {
                $totalMinutes = 0;
                foreach ($logs as $log) {
                    $morningIn  = strtotime($log->morning_in);
                    $morningOut = strtotime($log->morning_out);
                    if ($morningOut > $morningIn) {
                        $totalMinutes += ($morningOut - $morningIn) / 60;
                    }
                    if ($log->afternoon_in && $log->afternoon_out) {
                        $afternoonIn  = strtotime($log->afternoon_in);
                        $afternoonOut = strtotime($log->afternoon_out);
                        if ($afternoonOut > $afternoonIn) {
                            $totalMinutes += ($afternoonOut - $afternoonIn) / 60;
                        }
                    }
                }
                return [
                    'name'  => $logs->first()->trainee->name ?? '—',
                    'hours' => round($totalMinutes / 60, 1),
                ];
            })
            ->sortByDesc('hours')
            ->take(5)
            ->values();

        // Only include logs where trainee exists
        $dailyAttendance = TimeLog::with('trainee')
            ->whereDate('date', today())
            ->get()
            ->filter(fn($log) => $log->trainee !== null) // ← skip orphaned logs
            ->map(fn($log) => [
                'name'          => $log->trainee->name ?? '—',
                'morning_in'    => $log->morning_in,
                'morning_out'   => $log->morning_out,
                'afternoon_in'  => $log->afternoon_in,
                'afternoon_out' => $log->afternoon_out,
            ])
            ->values();

        // Only approved/active trainees in pending approvals
        $pendingApprovals = Trainee::where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($t) => [
                'id'     => $t->id,
                'name'   => $t->name   ?? '—',
                'school' => $t->school ?? '—',
                'email'  => $t->email  ?? '—',
            ]);

        return Inertia::render('Dashboard', [
            'activeSession'     => $activeSession,
            'presentToday'      => $presentToday,
            'totalInterns'      => $totalInterns,
            'pendingTasksCount' => $pendingTasksCount,
            'pendingTasks'      => $pendingTasks,
            'topTrainees'       => $topTrainees,
            'dailyAttendance'   => $dailyAttendance,
            'pendingApprovals'  => $pendingApprovals,
            'stats' => [
                ['name' => 'Interns Present Today', 'value' => "{$presentToday} / {$totalInterns}", 'icon' => 'Users'],
                ['name' => 'Active QR Session',     'value' => $activeSession ? 'Yes' : 'No',       'icon' => 'CheckCircle'],
                ['name' => 'Pending Task Reviews',  'value' => $pendingTasksCount,                  'icon' => 'Alert'],
            ],
        ]);
    }
}