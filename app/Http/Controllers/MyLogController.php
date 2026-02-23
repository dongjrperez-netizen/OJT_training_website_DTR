<?php

namespace App\Http\Controllers;

use App\Models\TimeLog;
use App\Models\QrSession;
use App\Models\DtrDownloadRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Carbon\Carbon;

class MyLogController extends Controller
{
    private function mapLogs($rawLogs): Collection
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
        ]);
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
            'totalHours' => round($logs->sum(fn($l) => $l['hours'] ?? 0), 1),
        ]);
    }

    public function addDtr()
    {
        $trainee = auth('trainee')->user();

        $logs = $this->mapLogs(
            TimeLog::where('trainee_id', $trainee->id)
                ->with('trainee')
                ->latest('date')
                ->get()
        );

        return Inertia::render('Trainee/MyLog/adddtr', [
            'dtrLogs'     => $logs,
            'totalHours'  => round($logs->sum(fn($l) => $l['hours'] ?? 0), 1),
            'traineeName' => $trainee->name,
            'traineeId'   => $trainee->id,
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

        // Pass trainee's own requests so the sidebar can show status + download link
        $myRequests = DtrDownloadRequest::where('trainee_id', $trainee->id)
            ->latest()
            ->get(['id', 'month', 'year', 'status', 'notes', 'created_at']);

        return Inertia::render('Trainee/MyLog/DTRshow', [
            'dtrLogs'     => $logs,
            'totalHours'  => round($logs->sum(fn($l) => $l['hours'] ?? 0), 1),
            'traineeName' => $trainee->name,
            'myRequests'  => $myRequests,
        ]);
    }

    public function storeBulk(Request $request)
    {
        $request->validate([
            'trainee_id'              => 'required|exists:trainees,id',
            'month'                   => 'required|integer|min:1|max:12',
            'year'                    => 'required|integer|min:2020|max:2100',
            'entries'                 => 'required|array|min:1',
            'entries.*.day'           => 'required|integer|min:1|max:31',
            'entries.*.morning_in'    => 'nullable|date_format:H:i',
            'entries.*.morning_out'   => 'nullable|date_format:H:i',
            'entries.*.afternoon_in'  => 'nullable|date_format:H:i',
            'entries.*.afternoon_out' => 'nullable|date_format:H:i',
        ]);

        $qrSessionId = $this->getDefaultQrSession();

        foreach ($request->entries as $entry) {
            $date = Carbon::createFromDate($request->year, $request->month, $entry['day'])->toDateString();

            TimeLog::updateOrCreate(
                ['trainee_id' => $request->trainee_id, 'date' => $date],
                [
                    'qr_session_id' => $qrSessionId,
                    'morning_in'    => $entry['morning_in']    ?? null,
                    'morning_out'   => $entry['morning_out']   ?? null,
                    'afternoon_in'  => $entry['afternoon_in']  ?? null,
                    'afternoon_out' => $entry['afternoon_out'] ?? null,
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