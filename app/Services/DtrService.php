<?php

namespace App\Services;

use App\Models\DtrDownloadRequest;
use App\Repositories\Contracts\DtrDownloadRequestRepositoryInterface;
use App\Repositories\Contracts\TimeLogRepositoryInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DtrService
{
    public function __construct(
        private readonly DtrDownloadRequestRepositoryInterface $dtrRepository,
        private readonly TimeLogRepositoryInterface $timeLogRepository,
    ) {}

    // -------------------------------------------------------------------------
    // Trainee-facing
    // -------------------------------------------------------------------------

    /**
     * Submit a new DTR download request on behalf of a trainee.
     */
    public function submitRequest(int $traineeId, int $month, int $year): DtrDownloadRequest
    {
        return $this->dtrRepository->create([
            'trainee_id' => $traineeId,
            'user_id'    => null,
            'month'      => $month,
            'year'       => $year,
            'status'     => 'pending',
            'notes'      => 'Request generated from DTR Sheet.',
        ]);
    }

    /**
     * Generate and stream the DTR PDF for a trainee.
     * Guards: trainee must own the request and it must be approved.
     */
    public function generateDtrPdf(DtrDownloadRequest $dtrDownloadRequest, object $trainee): Response
    {
        abort_if($dtrDownloadRequest->trainee_id !== $trainee->id, 403);
        abort_if(
            $dtrDownloadRequest->status !== 'approved',
            403,
            'This request has not been approved yet.'
        );

        $month     = $dtrDownloadRequest->month;
        $year      = $dtrDownloadRequest->year;
        $monthName = Carbon::createFromDate($year, $month, 1)->format('F');

        $rawLogs = $this->timeLogRepository
            ->getMonthlyLogsByTrainee($trainee->id, $month, $year)
            ->keyBy(fn($log) => Carbon::parse($log->date)->day);

        $daysInMonth  = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $totalMinutes = 0;
        $logsCount    = 0;

        $rows = $this->buildDtrRows(
            rawLogs: $rawLogs,
            daysInMonth: $daysInMonth,
            year: $year,
            month: $month,
            today: Carbon::today(),
            totalMinutes: $totalMinutes,
            logsCount: $logsCount,
        );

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

    // -------------------------------------------------------------------------
    // Admin-facing
    // -------------------------------------------------------------------------

    /**
     * Return all pending DTR requests (admin sees everything).
     */
    public function getPendingRequests(): Collection
    {
        return $this->dtrRepository->getPendingRequests();
    }

    // -------------------------------------------------------------------------
    // Supervisor-facing
    // -------------------------------------------------------------------------

    /**
     * Return pending DTR requests scoped to the supervisor's assigned trainees.
     */
    public function getPendingRequestsForSupervisor(int $supervisorId): Collection
    {
        $traineeIds = DB::table('trainees_assignments')
            ->where('user_id', $supervisorId)
            ->pluck('trainee_id')
            ->toArray();

        return $this->dtrRepository->getPendingRequestsForTrainees($traineeIds);
    }

    // -------------------------------------------------------------------------
    // Shared: Admin + Supervisor
    // -------------------------------------------------------------------------

    /**
     * Approve a DTR request.
     * Supervisors get an extra ownership check before this is called (see controller).
     */
    public function approve(
        DtrDownloadRequest $dtrDownloadRequest,
        int $reviewerId,
        ?string $notes = null,
    ): DtrDownloadRequest {
        return $this->dtrRepository->update($dtrDownloadRequest, [
            'status'      => 'approved',
            'user_id'     => $reviewerId,
            'reviewed_at' => now(),
            'notes'       => $notes,
        ]);
    }

    /**
     * Reject a DTR request.
     * Supervisors get an extra ownership check before this is called (see controller).
     */
    public function reject(
        DtrDownloadRequest $dtrDownloadRequest,
        int $reviewerId,
        ?string $notes = null,
    ): DtrDownloadRequest {
        return $this->dtrRepository->update($dtrDownloadRequest, [
            'status'      => 'rejected',
            'user_id'     => $reviewerId,
            'reviewed_at' => now(),
            'notes'       => $notes,
        ]);
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    private function buildDtrRows(
        Collection $rawLogs,
        int $daysInMonth,
        int $year,
        int $month,
        Carbon $today,
        int &$totalMinutes,
        int &$logsCount,
    ): Collection {
        return collect(range(1, $daysInMonth))->map(
            function (int $day) use ($rawLogs, $year, $month, $today, &$totalMinutes, &$logsCount) {
                $log     = $rawLogs->get($day);
                $isToday = Carbon::createFromDate($year, $month, $day)->isSameDay($today);

                if (! $log) {
                    return ['day' => $day, 'logged' => false, 'is_today' => $isToday];
                }

                $logsCount++;

                [$status, $badgeCls] = $this->resolveStatus($log);

                return [
                    'day'           => $day,
                    'logged'        => true,
                    'is_today'      => $isToday,
                    'morning_in'    => $this->formatTime($log->morning_in),
                    'morning_out'   => $this->formatTime($log->morning_out),
                    'afternoon_in'  => $this->formatTime($log->afternoon_in),
                    'afternoon_out' => $this->formatTime($log->afternoon_out),
                    'hours'         => $this->computeHours($log, $totalMinutes),
                    'status'        => $status,
                    'badge_cls'     => $badgeCls,
                ];
            }
        );
    }

    private function computeHours(object $log, int &$totalMinutes): ?float
    {
        if (! ($log->morning_in && $log->morning_out && $log->afternoon_in && $log->afternoon_out)) {
            return null;
        }

        $mins = Carbon::parse($log->morning_in)->diffInMinutes(Carbon::parse($log->morning_out))
              + Carbon::parse($log->afternoon_in)->diffInMinutes(Carbon::parse($log->afternoon_out));

        $totalMinutes += $mins;

        return round($mins / 60, 1);
    }

    private function resolveStatus(object $log): array
    {
        return match (true) {
            ! empty($log->afternoon_out) => ['Complete', 'badge-complete'],
            ! empty($log->afternoon_in)  => ['PM In',    'badge-pm-in'   ],
            ! empty($log->morning_out)   => ['Lunch',    'badge-lunch'   ],
            ! empty($log->morning_in)    => ['AM In',    'badge-am-in'   ],
            default                      => ['Absent',   'badge-absent'  ],
        };
    }

    private function formatTime(?string $time): string
    {
        return $time ? Carbon::parse($time)->format('h:i A') : '—';
    }
}