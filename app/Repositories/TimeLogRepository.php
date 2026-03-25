<?php

namespace App\Repositories;

use App\Models\TimeLog;
use App\Repositories\Contracts\TimeLogRepositoryInterface;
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
}