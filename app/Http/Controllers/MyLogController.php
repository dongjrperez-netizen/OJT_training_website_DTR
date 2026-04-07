<?php

namespace App\Http\Controllers;

use App\Models\TimeLog;
use App\Models\QrSession;
use App\Models\DtrDownloadRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class MyLogController extends Controller
{
    private function computeMinutes(string $in, string $out): int
    {
        $inTime  = strtotime($in);
        $outTime = strtotime($out);
        if (!$inTime || !$outTime || $outTime <= $inTime) return 0;
        $minutes    = ($outTime - $inTime) / 60;
        $lunchStart = strtotime('12:00:00');
        $lunchEnd   = strtotime('13:00:00');
        if ($inTime < $lunchEnd && $outTime > $lunchStart) {
            $overlap  = min($outTime, $lunchEnd) - max($inTime, $lunchStart);
            $minutes -= $overlap / 60;
        }
        return (int) max($minutes, 0);
    }

    private function mapLogs($rawLogs): array
    {
        return $rawLogs->map(fn($log) => [
            'id'            => $log->id,
            'trainee_id'    => $log->trainee_id,
            'student_name'  => $log->trainee
                ? trim("{$log->trainee->first_name} {$log->trainee->middle_name} {$log->trainee->last_name}")
                : '—',
            'date'          => $log->date,
            'morning_in'    => $log->morning_in,
            'morning_out'   => $log->morning_out,
            'afternoon_in'  => $log->afternoon_in,
            'afternoon_out' => $log->afternoon_out,
            'attendance_status' => $log->status,
            'hours'         => $log->morning_in && $log->morning_out
                ? round($this->computeMinutes($log->morning_in, $log->morning_out) / 60, 1)
                : null,
        ])->values()->toArray();
    }

    public function index()
    {
        $trainee = auth('trainee')->user();

        $logs = $this->mapLogs(
            TimeLog::where('trainee_id', $trainee->id)
                ->with('trainee')
                ->latest('date')
                ->get()
        );

        return Inertia::render('Trainee/MyLog/index', [
            'dtrLogs'    => $logs,
            'trainees'   => \App\Models\Trainee::all()->map(fn($t) => [
                'id'   => $t->id,
                'name' => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
            ]),
            'totalHours' => round(array_sum(array_column($logs, 'hours')), 1),
        ]);
    }

    public function dtr()
    {
        $trainee = auth('trainee')->user();

        $logs = $this->mapLogs(
            TimeLog::where('trainee_id', $trainee->id)
                ->with('trainee')
                ->latest('date')
                ->get()
        );

        $myRequests = DtrDownloadRequest::where('trainee_id', $trainee->id)
            ->latest()
            ->get(['id', 'start_date', 'end_date', 'status', 'notes', 'created_at']);

        return Inertia::render('Trainee/MyLog/DTRshow', [
            'dtrLogs'     => $logs,
            'totalHours'  => round(array_sum(array_column($logs, 'hours')), 1),
            'traineeName' => trim("{$trainee->first_name} {$trainee->middle_name} {$trainee->last_name}"),
            'myRequests'  => $myRequests,
        ]);
    }
}