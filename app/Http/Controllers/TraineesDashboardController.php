<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\TraineesHours;
use App\Models\AssignTaskTo;
use App\Models\TimeLog;
use App\Models\QrSession;
use App\Models\Task;

class TraineesDashboardController extends Controller
{
    public function index()
    {
        $trainee      = auth('trainee')->user();
        $traineeHours = TraineesHours::where('trainee_id', $trainee->id)->first();


        $activeSession = QrSession::where('is_active', true)->first();
        $scanUrl = $activeSession ? route('qr.scan', ['token' => $activeSession->token]) : null;

        // Get today's log to determine current clock state
        $todayLog =  TimeLog::where('trainee_id', $trainee->id)
            ->whereDate('date', today())
            ->first();

        $clockState = 'none'; // no session
        if ($activeSession && $todayLog) {
            if    (!$todayLog->morning_in)    $clockState = 'morning_in';
            elseif(!$todayLog->morning_out)   $clockState = 'morning_out';
            elseif(!$todayLog->afternoon_in)  $clockState = 'afternoon_in';
            elseif(!$todayLog->afternoon_out) $clockState = 'afternoon_out';
            else                              $clockState = 'done';
        } elseif ($activeSession) {
            $clockState = 'morning_in';
        }


        $totalTasks     = AssignTaskTo::where('trainee_id', $trainee->id)->count();
        $completedTasks = AssignTaskTo::where('trainee_id', $trainee->id)
            ->whereHas('task', fn($q) => $q->where('status', 'completed'))
            ->count();

        $remainingHours = (float) ($traineeHours?->remaininghours ?? 0);
        $remainingDays  = $remainingHours > 0 ? ceil($remainingHours / 9) : 0;

        $recentLogs = TimeLog::where('trainee_id', $trainee->id)
            ->orderByDesc('date')
            ->limit(7)
            ->get()
            ->map(fn($log) => [
                'date'          => $log->date,
                'morning_in'    => $log->morning_in,
                'morning_out'   => $log->morning_out,
                'afternoon_in'  => $log->afternoon_in,
                'afternoon_out' => $log->afternoon_out,
            ]);

        $pendingTasks = AssignTaskTo::where('trainee_id', $trainee->id)
            ->whereHas('task', fn($q) => $q->whereIn('status', ['pending', 'in_progress']))
            ->with('task')
            ->get()
            ->map(fn($a) => [
                'id'       => $a->task->id,
                'title'    => $a->task->task,
                'priority' => $a->task->priority,
                'deadline' => $a->task->deadline,
                'status'   => $a->task->status,
            ]);

        return Inertia::render('TraineesDashboard', [

            'trainee' => [
                'name'        => $trainee->name,
                'id'          => 'INT-' . str_pad($trainee->id, 4, '0', STR_PAD_LEFT),
                'email'       => $trainee->email,
                'school'      => $trainee->school,
                'gender'      => $trainee->gender,
                'address'     => $trainee->address,
                'phonenumber' => $trainee->phonenumber,
                'status'      => $trainee->status,
            ],
            'traineeHours' => [
                'currenthours'   => $traineeHours?->currenthours   ?? 0,
                'requiredhours'  => $traineeHours?->requiredhours  ?? 0,
                'remaininghours' => $traineeHours?->remaininghours ?? 0,
            ],
            'taskStats' => [
                'completed' => $completedTasks,
                'total'     => $totalTasks,
            ],
                'remainingDays' => $remainingDays,
                'recentLogs'    => $recentLogs,
                'pendingTasks'  => $pendingTasks,

                'scanUrl'    => $scanUrl,
                'clockState' => $clockState,
                'todayLog'   => $todayLog ? [
                    'morning_in'    => $todayLog->morning_in,
                    'morning_out'   => $todayLog->morning_out,
                    'afternoon_in'  => $todayLog->afternoon_in,
                    'afternoon_out' => $todayLog->afternoon_out,
                ] : null,
        ]);
    }
}