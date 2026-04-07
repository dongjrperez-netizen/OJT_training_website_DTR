<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\AssignTaskTo;
use App\Models\TimeLog;
use App\Models\QrSession;
use App\Models\Task;
use Carbon\Carbon;

class TraineesDashboardController extends Controller
{
    public function index()
    {
        $trainee = auth('trainee')->user();

        $activeSession = QrSession::where('is_active', true)
            ->where(fn($q) => $q->whereNull('valid_until')->orWhere('valid_until', '>=', now()))
            ->first();
        $scanUrl = $activeSession ? route('qr.scan', ['token' => $activeSession->token]) : null;

        $todayLog = TimeLog::where('trainee_id', $trainee->id)
            ->whereDate('date', today())
            ->first();

        $clockState = 'none';
        if ($activeSession && $todayLog) {
            if    (!$todayLog->morning_in)  $clockState = 'time_in';
            elseif(!$todayLog->morning_out) $clockState = 'time_out';
            else                            $clockState = 'done';
        } elseif ($activeSession) {
            $clockState = 'time_in';
        }

        $totalTasks     = AssignTaskTo::where('trainee_id', $trainee->id)->count();
        $completedTasks = AssignTaskTo::where('trainee_id', $trainee->id)
            ->whereHas('task', fn($q) => $q->where('status', 'completed'))
            ->count();

        $currentHoursLive = TimeLog::where('trainee_id', $trainee->id)
            ->whereNotNull('morning_in')
            ->whereNotNull('morning_out')
            ->get()
            ->sum(function ($log) {
                $inTime  = strtotime($log->morning_in);
                $outTime = strtotime($log->morning_out);
                $mins    = ($outTime - $inTime) / 60;
                $lunchStart = strtotime('12:00:00');
                $lunchEnd   = strtotime('13:00:00');
                if ($inTime < $lunchEnd && $outTime > $lunchStart) {
                    $mins -= (min($outTime, $lunchEnd) - max($inTime, $lunchStart)) / 60;
                }
                return max($mins, 0) / 60;
            });

        $currentHoursLive = round($currentHoursLive, 1);
        $requiredHours    = (float) ($trainee->ojt_hours ?? 0);
        $remainingHours   = max(0, $requiredHours - $currentHoursLive);
        $remainingDays    = $remainingHours > 0 ? ceil($remainingHours / 9) : 0;

        $recentLogs = TimeLog::where('trainee_id', $trainee->id)
            ->orderByDesc('date')
            ->limit(7)
            ->get()
            ->map(fn($log) => [
                'date'               => $log->date,
                'morning_in'         => $log->morning_in,
                'morning_out'        => $log->morning_out,
                'attendance_status'  => $log->status,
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
                'name'        => trim("{$trainee->first_name} {$trainee->middle_name} {$trainee->last_name}"),
                'id'          => 'INT-' . str_pad($trainee->id, 4, '0', STR_PAD_LEFT),
                'email'       => $trainee->email,
                'school'      => $trainee->school,
                'gender'      => $trainee->gender,
                'address'     => $trainee->address,
                'phonenumber' => $trainee->phonenumber,
                'status'      => $trainee->status,
            ],
            'traineeHours' => [
                'currenthours'   => $currentHoursLive,
                'requiredhours'  => $requiredHours,
                'remaininghours' => $remainingHours,  
            ],
            'taskStats' => [
                'completed' => $completedTasks,
                'total'     => $totalTasks,
            ],
            'remainingDays' => $remainingDays,
            'recentLogs'    => $recentLogs,
            'pendingTasks'  => $pendingTasks,
            'scanUrl'       => $scanUrl,
            'clockState'    => $clockState,
            'todayLog'      => $todayLog ? [
                'morning_in'  => $todayLog->morning_in,
                'morning_out' => $todayLog->morning_out,
            ] : null,
        ]);
    }
}