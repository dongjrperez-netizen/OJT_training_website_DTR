<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrSession;
use App\Models\TimeLog;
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

        $log = TimeLog::where('trainee_id', $trainee->id)
            ->whereDate('date', today())
            ->first();

        if (!$log) {
            TimeLog::create([
                'trainee_id'    => $trainee->id,
                'qr_session_id' => $qrSession->id,
                'date'          => today(),
                'morning_in'    => now()->format('H:i:s'),
            ]);
            return redirect()->route('mylog.index')->with('success', 'Morning In recorded!');
        }

        if (!$log->morning_out) {
            $log->update(['morning_out' => now()->format('H:i:s')]);
            return redirect()->route('mylog.index')->with('success', 'Morning Out recorded!');
        }

        if (!$log->afternoon_in) {
            $log->update(['afternoon_in' => now()->format('H:i:s')]);
            return redirect()->route('mylog.index')->with('success', 'Afternoon In recorded!');
        }

        if (!$log->afternoon_out) {
            $log->update(['afternoon_out' => now()->format('H:i:s')]);
            return redirect()->route('mylog.index')->with('success', 'Afternoon Out recorded!');
        }

        return redirect()->route('mylog.index')->with('info', 'Attendance already completed for today.');
    }
}