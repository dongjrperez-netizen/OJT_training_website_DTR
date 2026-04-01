<?php

namespace App\Repositories\Contracts;

use Carbon\Carbon;
use Illuminate\Support\Collection;

interface TimeLogRepositoryInterface
{
    public function getMonthlyLogsByTrainee(int $traineeId, int $month, int $year): Collection;
    public function getLogsByTraineeAndDateRange(int $traineeId, Carbon $startDate, Carbon $endDate): Collection;
}