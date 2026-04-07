<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TimeLog;
use App\Models\Trainee;
use App\Models\TraineesAssignment;
use App\Models\QrSession;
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

        $logs = $this->mapLogs(
            TimeLog::with('trainee')
                ->whereIn('trainee_id', $traineeIds)
                ->latest('date')
                ->get()
        );

        $trainees = Trainee::where('status', 'active')
            ->whereIn('id', $traineeIds)
            ->get()
            ->map(fn($t) => [
                'id'   => $t->id,
                'name' => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
            ]);

        return Inertia::render('Supervisor/TraineeDTR/index', [
            'dtrLogs'  => $logs,
            'trainees' => $trainees,
        ]);
    }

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
            'hours'         => $log->morning_in && $log->morning_out
                ? round($this->computeMinutes($log->morning_in, $log->morning_out) / 60, 1)
                : null,
        ])->values()->toArray();
    }

    public function addDtr()
    {
        $supervisorId = Auth::id();

        $traineeIds = TraineesAssignment::where('user_id', $supervisorId)
            ->pluck('trainee_id');

        $trainees = Trainee::whereIn('id', $traineeIds)
            ->where('status', 'active')
            ->get()
            ->map(fn($t) => [
                'id'   => $t->id,
                'name' => trim("{$t->first_name} {$t->middle_name} {$t->last_name}"),
            ]);

        $logs = $this->mapLogs(
            TimeLog::with('trainee')
                ->whereIn('trainee_id', $traineeIds)
                ->latest('date')
                ->get()
        );

        return Inertia::render('Supervisor/TraineeDTR/adddtr', [
            'trainees'   => $trainees,
            'dtrLogs'    => $logs,
            'totalHours' => 0,
        ]);
    }

    public function storeBulk(Request $request)
    {
        $request->validate([
            'trainee_id'    => 'required|exists:trainees,id',
            'month'         => 'required|integer|min:1|max:12',
            'year'          => 'required|integer|min:2020|max:2100',
            'entries'       => 'required|array|min:1',
            'entries.*.day' => 'required|integer|min:1|max:31',
        ]);

        $qrSessionId = $this->getDefaultQrSession();

        foreach ($request->entries as $entry) {
            $date = Carbon::createFromDate($request->year, $request->month, $entry['day'])->toDateString();

            TimeLog::updateOrCreate(
                ['trainee_id' => $request->trainee_id, 'date' => $date],
                [
                    'qr_session_id' => $qrSessionId,
                    'morning_in'    => $entry['morning_in']  ?? null,
                    'morning_out'   => $entry['morning_out'] ?? null,
                ]
            );
        }

        return back()->with('success', 'DTR entries saved successfully.');
    }

    private function getDefaultQrSession(): int
    {
        $session = QrSession::where('is_active', true)->latest()->first()
            ?? QrSession::latest()->first();

        return $session?->id ?? 1;
    }
}
