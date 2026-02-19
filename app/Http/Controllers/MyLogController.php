<?php
namespace App\Http\Controllers;

use App\Models\TimeLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class MyLogController extends Controller
{
   public function index()
    {
        $trainee = auth('trainee')->user();

        // 1. Get all trainees for the dropdown in the modal
        // (Assuming you have a Trainee model, otherwise adjust as needed)
        $trainees = \App\Models\Trainee::all(['id', 'name']);

        $rawLogs = TimeLog::where('trainee_id', $trainee->id)
            ->with('trainee') // Eager load to avoid N+1 issues
            ->latest('date')
            ->get();

        $logs = $rawLogs->map(fn($log) => [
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
        ]);

        // Calculate totals if you still want to show them in the UI later
        $totalHours = $logs->sum(fn($l) => $l['hours'] ?? 0);

        return Inertia::render('Trainee/MyLog/index', [
            'dtrLogs'    => $logs,        // Fixed name to match Vue
            'trainees'   => $trainees,   // Added so the select dropdown works
            'totalHours' => round($totalHours, 1),
        ]);
    }
}