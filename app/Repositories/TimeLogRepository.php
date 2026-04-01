<?php

namespace App\Repositories;

use App\Models\TimeLog;
use App\Repositories\Contracts\TimeLogRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TimeLogRepository implements TimeLogRepositoryInterface
{
    public function getMonthlyLogsByTrainee(int $traineeId, int $month, int $year): Collection
    {
        return TimeLog::where('trainee_id', $traineeId)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date')
            ->get();
    }

    public function getLogsByTraineeAndDateRange(int $traineeId, Carbon $startDate, Carbon $endDate): Collection
    {
        return TimeLog::where('trainee_id', $traineeId)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->orderBy('date')
            ->get();
    }
}