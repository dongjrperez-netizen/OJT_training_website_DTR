<?php

namespace App\Http\Controllers;

use App\Models\DtrDownloadRequest;
use App\Models\TimeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class DtrDownloadRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer',
        ]);

        $traineeId = auth('trainee')->id();

        DtrDownloadRequest::create([
            'trainee_id' => $traineeId,
            'user_id'    => null,
            'month'      => $request->month,
            'year'       => $request->year,
            'status'     => 'pending',
            'notes'      => 'Request generated from DTR Sheet.',
        ]);

        return back()->with('message', 'Download request submitted successfully!');
    }

    private function fetchRequests()
    {
        return DtrDownloadRequest::with(['trainee', 'reviewer'])
            ->where('status', 'pending')
            ->latest()
            ->get();
    }

    public function DtrRequestAdmin()
    {
        return Inertia::render('DTR/request', [
            'dtrrequest' => $this->fetchRequests(),
            'role'       => 'admin',
        ]);
    }

    public function DtrRequestSupervisor()
    {
        $supervisorId = Auth::id();

        $assignedTraineeIds = \DB::table('trainees_assignments')
            ->where('user_id', $supervisorId)
            ->pluck('trainee_id');

        $dtrrequest = DtrDownloadRequest::with(['trainee', 'reviewer'])
            ->whereIn('trainee_id', $assignedTraineeIds)
            ->where('status', 'pending')
            ->latest()
            ->get();

        return Inertia::render('DTR/request', [
            'dtrrequest' => $dtrrequest,
            'role'       => 'supervisor',
        ]);
    }

    public function approve(Request $request, DtrDownloadRequest $dtrDownloadRequest)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $dtrDownloadRequest->update([
            'status'      => 'approved',
            'user_id'     => Auth::id(),
            'reviewed_at' => now(),
            'notes'       => $request->notes ?? null,
        ]);

        return back()->with('message', 'DTR request approved successfully.');
    }

    public function reject(Request $request, DtrDownloadRequest $dtrDownloadRequest)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $dtrDownloadRequest->update([
            'status'      => 'rejected',
            'user_id'     => Auth::id(),
            'reviewed_at' => now(),
            'notes'       => $request->notes ?? null,
        ]);

        return back()->with('message', 'DTR request rejected.');
    }

    public function download(DtrDownloadRequest $dtrDownloadRequest)
    {
        $trainee = auth('trainee')->user();

        abort_if($dtrDownloadRequest->trainee_id !== $trainee->id, 403);
        abort_if($dtrDownloadRequest->status !== 'approved', 403, 'This request has not been approved yet.');

        $month = $dtrDownloadRequest->month;
        $year  = $dtrDownloadRequest->year;

        $rawLogs = TimeLog::where('trainee_id', $trainee->id)
            ->whereYear('date',  $year)
            ->whereMonth('date', $month)
            ->orderBy('date')
            ->get()
            ->keyBy(fn($log) => Carbon::parse($log->date)->day);

        $daysInMonth  = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $today        = Carbon::today();
        $monthName    = Carbon::createFromDate($year, $month, 1)->format('F');
        $totalMinutes = 0;
        $logsCount    = 0;

        $rows = collect(range(1, $daysInMonth))->map(function ($day) use (
            $rawLogs, $year, $month, $today, &$totalMinutes, &$logsCount
        ) {
            $log     = $rawLogs->get($day);
            $isToday = Carbon::createFromDate($year, $month, $day)->isSameDay($today);

            if (!$log) {
                return ['day' => $day, 'logged' => false, 'is_today' => $isToday];
            }

            $logsCount++;
            $hours = null;

            if ($log->morning_in && $log->morning_out && $log->afternoon_in && $log->afternoon_out) {
                $mins  = Carbon::parse($log->morning_in)->diffInMinutes(Carbon::parse($log->morning_out))
                       + Carbon::parse($log->afternoon_in)->diffInMinutes(Carbon::parse($log->afternoon_out));
                $hours = round($mins / 60, 1);
                $totalMinutes += $mins;
            }

            [$status, $badgeCls] = match(true) {
                !empty($log->afternoon_out) => ['Complete', 'badge-complete'],
                !empty($log->afternoon_in)  => ['PM In',    'badge-pm-in'   ],
                !empty($log->morning_out)   => ['Lunch',    'badge-lunch'   ],
                !empty($log->morning_in)    => ['AM In',    'badge-am-in'   ],
                default                     => ['Absent',   'badge-absent'  ],
            };

            return [
                'day'          => $day,
                'logged'       => true,
                'is_today'     => $isToday,
                'morning_in'   => $log->morning_in    ? Carbon::parse($log->morning_in)->format('h:i A')    : '—',
                'morning_out'  => $log->morning_out   ? Carbon::parse($log->morning_out)->format('h:i A')   : '—',
                'afternoon_in' => $log->afternoon_in  ? Carbon::parse($log->afternoon_in)->format('h:i A')  : '—',
                'afternoon_out'=> $log->afternoon_out ? Carbon::parse($log->afternoon_out)->format('h:i A') : '—',
                'hours'        => $hours,
                'status'       => $status,
                'badge_cls'    => $badgeCls,
            ];
        });

        $pdf = Pdf::loadView('pdf.dtr', [
            'requestId'   => $dtrDownloadRequest->id,
            'traineeName' => $trainee->name,
            'school'      => $trainee->school ?? null,
            'month'       => $month,
            'year'        => $year,
            'monthName'   => $monthName,
            'daysInMonth' => $daysInMonth,
            'logsCount'   => $logsCount,
            'totalHours'  => round($totalMinutes / 60, 1),
            'rows'        => $rows,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("DTR_{$trainee->name}_{$monthName}_{$year}.pdf");
    }
}