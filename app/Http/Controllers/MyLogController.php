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
    private function mapLogs($rawLogs): array
    {
        return $rawLogs->map(fn($log) => [
            'id'            => $log->id,
            'trainee_id'    => $log->trainee_id,
            'student_name'  => $log->trainee?->name ?? '—',
            'date'          => $log->date,
            'morning_in'    => $log->morning_in,
            'morning_out'   => $log->morning_out,
            'afternoon_in'  => $log->afternoon_in,
            'afternoon_out' => $log->afternoon_out,
            'hours'         => $log->morning_in && $log->morning_out && $log->afternoon_in && $log->afternoon_out
                ? round(
                    (
                        Carbon::parse($log->morning_in)->diffInMinutes(Carbon::parse($log->morning_out)) +
                        Carbon::parse($log->afternoon_in)->diffInMinutes(Carbon::parse($log->afternoon_out))
                    ) / 60, 1
                )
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
            'trainees'   => \App\Models\Trainee::all(['id', 'name']),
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
            ->get(['id', 'month', 'year', 'status', 'notes', 'created_at']);

        return Inertia::render('Trainee/MyLog/DTRshow', [
            'dtrLogs'     => $logs,
            'totalHours'  => round(array_sum(array_column($logs, 'hours')), 1),
            'traineeName' => $trainee->name,
            'myRequests'  => $myRequests,
        ]);
    }
}