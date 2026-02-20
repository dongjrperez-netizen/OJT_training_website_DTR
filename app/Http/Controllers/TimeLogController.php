<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrSession;
use App\Models\TimeLog;
use App\Models\TraineesHours;
use Inertia\Inertia;

class TimeLogController extends Controller
{
    public function scanner()
    {
        return Inertia::render('Trainee/timelog');
    }

    public function scan(Request $request, $token)
    {
        $qrSession = QrSession::where('token', $token)
            ->whereDate('valid_from', '<=', today())
            ->whereDate('valid_until', '>=', today())
            ->firstOrFail();

        $trainee = auth('trainee')->user();

        $schedule = [
            'morning_in'    => '08:00:00',
            'morning_out'   => '12:00:00',
            'afternoon_in'  => '13:00:00',
            'afternoon_out' => '18:00:00',
        ];

        $log = TimeLog::where('trainee_id', $trainee->id)
            ->whereDate('date', today())
            ->first();

        $clamp = fn($field) => now()->format('H:i:s') < $schedule[$field]
            ? $schedule[$field]
            : now()->format('H:i:s');

        if (!$log) {
            TimeLog::create([
                'trainee_id'    => $trainee->id,
                'qr_session_id' => $qrSession->id,
                'date'          => today(),
                'morning_in'    => $clamp('morning_in'),
            ]);
            return redirect()->route('mylog.index')->with('success', 'Morning In recorded!');
        }

        if (!$log->morning_out) {
            $log->update(['morning_out' => $clamp('morning_out')]);
            return redirect()->route('mylog.index')->with('success', 'Morning Out recorded!');
        }

        if (!$log->afternoon_in) {
            $log->update(['afternoon_in' => $clamp('afternoon_in')]);
            return redirect()->route('mylog.index')->with('success', 'Afternoon In recorded!');
        }

        if (!$log->afternoon_out) {
            $log->update(['afternoon_out' => $clamp('afternoon_out')]);

    
            $this->recalculateHours($trainee->id);

            return redirect()->route('mylog.index')->with('success', 'Afternoon Out recorded!');
        }

        return redirect()->route('mylog.index')->with('info', 'Attendance already completed for today.');
    }

    private function recalculateHours(int $traineeId): void
    {
        $logs = TimeLog::where('trainee_id', $traineeId)
            ->whereNotNull('morning_in')
            ->whereNotNull('morning_out')
            ->get();

        $totalMinutes = 0;

        foreach ($logs as $log) {
            $morningIn  = strtotime($log->morning_in);
            $morningOut = strtotime($log->morning_out);
            if ($morningIn && $morningOut && $morningOut > $morningIn) {
                $totalMinutes += ($morningOut - $morningIn) / 60;
            }

            if ($log->afternoon_in && $log->afternoon_out) {
                $afternoonIn  = strtotime($log->afternoon_in);
                $afternoonOut = strtotime($log->afternoon_out);
                if ($afternoonIn && $afternoonOut && $afternoonOut > $afternoonIn) {
                    $totalMinutes += ($afternoonOut - $afternoonIn) / 60;
                }
            }
        }

        $totalHours     = round($totalMinutes / 60, 2);
        $traineeHours   = TraineesHours::firstOrCreate(['trainee_id' => $traineeId]);
        $required       = (float) ($traineeHours->requiredhours ?? 0);
        $remaining      = max(round($required - $totalHours, 2), 0);

        $traineeHours->update([
            'currenthours'   => $totalHours,
            'remaininghours' => $remaining,
        ]);
    }
}