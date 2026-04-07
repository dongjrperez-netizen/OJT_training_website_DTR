<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QrSession;
use App\Models\TimeLog;
use App\Models\TraineesHours;
use App\Models\OjtTimeLogs;
use App\Models\OfficeLocation;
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
            ->where('is_active', true)
            ->where(fn($q) => $q->whereNull('valid_until')->orWhere('valid_until', '>=', now()))
            ->first();

        if (!$qrSession) {
            return response()->json(['message' => 'This QR Code has been deactivated by Admin.'], 403);
        }

        $officeLocation = OfficeLocation::latest()->first();

        if ($officeLocation) {
            $lat = $request->input('lat');
            $lng = $request->input('lng');

            if (!$lat || !$lng) {
                return response()->json([
                    'message' => 'Location access is required to clock in. Please allow location permission and try again.',
                ], 403);
            }

            $distance = $this->getDistanceInMeters($lat, $lng, $officeLocation->latitude, $officeLocation->longitude);

            if ($distance > $officeLocation->allowed_radius) {
                return response()->json([
                    'message' => "You are too far from the office. You are {$distance}m away but must be within {$officeLocation->allowed_radius}m.",
                ], 403);
            }
        }

        $trainee       = auth('trainee')->user();
        $adminSettings = OjtTimeLogs::latest()->first();

        $timeIn  = $adminSettings->time_in  ?? '08:00:00';
        $timeOut = $adminSettings->time_out  ?? '17:00:00';

        $now = now()->format('H:i:s');

        $log = TimeLog::where('trainee_id', $trainee->id)
            ->whereDate('date', today())
            ->first();

        if ($log && $log->morning_out) {
            return response()->json([
                'message' => 'You have already completed attendance for today.',
            ], 200);
        }

        // Clamp only for Time In: if scan is before scheduled time_in, record time_in
        $recordedIn = $now < $timeIn ? $timeIn : $now;
        $status     = $now > $timeIn ? 'late' : 'on_time';

        if (!$log) {
            TimeLog::create([
                'trainee_id'    => $trainee->id,
                'qr_session_id' => $qrSession->id,
                'date'          => today(),
                'status'        => $status,
                'morning_in'    => $recordedIn,
            ]);
            $msg = $status === 'late' ? 'Time In recorded! (Late)' : 'Time In recorded!';
            return response()->json(['message' => $msg, 'status' => 'success']);
        }

        if (!$log->morning_out) {
            $log->update(['morning_out' => $now]);
            $this->recalculateHours($trainee->id);
            return response()->json(['message' => 'Time Out recorded!', 'status' => 'success']);
        }

        return response()->json(['message' => 'Attendance already completed for today.', 'status' => 'success']);
    }

    private function getDistanceInMeters($lat1, $lng1, $lat2, $lng2): int
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
        + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
        * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return (int) round($earthRadius * $c);
    }

    private function computeMinutes(string $in, string $out): int
    {
        $inTime  = strtotime($in);
        $outTime = strtotime($out);
        if (!$inTime || !$outTime || $outTime <= $inTime) return 0;

        $minutes = ($outTime - $inTime) / 60;

        // Deduct 1-hour lunch break (12:00 - 13:00) if the shift spans it
        $lunchStart = strtotime('12:00:00');
        $lunchEnd   = strtotime('13:00:00');
        if ($inTime < $lunchEnd && $outTime > $lunchStart) {
            $overlapStart = max($inTime, $lunchStart);
            $overlapEnd   = min($outTime, $lunchEnd);
            $minutes -= ($overlapEnd - $overlapStart) / 60;
        }

        return (int) max($minutes, 0);
    }

    private function recalculateHours(int $traineeId): void
    {
        $logs = TimeLog::where('trainee_id', $traineeId)
            ->whereNotNull('morning_in')
            ->whereNotNull('morning_out')
            ->get();

        $totalMinutes = 0;

        foreach ($logs as $log) {
            $totalMinutes += $this->computeMinutes($log->morning_in, $log->morning_out);
        }

        $totalHours   = round($totalMinutes / 60, 2);
        $traineeHours = TraineesHours::firstOrCreate(['trainee_id' => $traineeId]);
        $required     = (float) ($traineeHours->requiredhours ?? 0);
        $remaining    = max(round($required - $totalHours, 2), 0);

        $traineeHours->update([
            'currenthours'   => $totalHours,
            'remaininghours' => $remaining,
        ]);
    }
}