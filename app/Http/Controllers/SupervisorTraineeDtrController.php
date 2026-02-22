<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimeLog;
use App\Models\Trainee;
use App\Models\TraineesAssignment;
use Carbon\Carbon;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class SupervisorTraineeDtrController extends Controller
{
    public function index()
    {
        $supervisorId = Auth::id();

       
        $traineeIds = TraineesAssignment::where('user_id', $supervisorId)
            ->pluck('trainee_id');

        $logs = TimeLog::with('trainee')
            ->whereIn('trainee_id', $traineeIds)
            ->latest('date')
            ->get()
            ->map(fn($log) => [
                'id'            => $log->id,
                'trainee_id'    => $log->trainee_id,
                'student_name'  => $log->trainee?->name ?? '—',
                'date'          => $log->date,
                'morning_in'    => $log->morning_in,
                'morning_out'   => $log->morning_out,
                'afternoon_in'  => $log->afternoon_in,
                'afternoon_out' => $log->afternoon_out,
                'hours'         => $log->morning_in && $log->morning_out
                    ? round((
                        Carbon::parse($log->morning_in)->diffInMinutes(Carbon::parse($log->morning_out)) +
                        ($log->afternoon_in && $log->afternoon_out
                            ? Carbon::parse($log->afternoon_in)->diffInMinutes(Carbon::parse($log->afternoon_out))
                            : 0)
                    ) / 60, 1)
                    : null,
            ]);

        $trainees = Trainee::where('status', 'active')
            ->whereIn('id', $traineeIds)
            ->get();

        return Inertia::render('Supervisor/TraineeDTR/index', [
            'dtrLogs'     => $logs,
            'trainees' => $trainees,
        ]);
    }
}