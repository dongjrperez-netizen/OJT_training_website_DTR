<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface TimeLogRepositoryInterface
{
    public function getMonthlyLogsByTrainee(int $traineeId, int $month, int $year): Collection;
}