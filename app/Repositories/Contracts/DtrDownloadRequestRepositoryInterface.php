<?php

namespace App\Repositories\Contracts;

use App\Models\DtrDownloadRequest;
use Illuminate\Support\Collection;

interface DtrDownloadRequestRepositoryInterface
{
    public function create(array $data): DtrDownloadRequest;

    public function getPendingRequests(): Collection;

    public function getPendingRequestsForTrainees(array $traineeIds): Collection;

    public function update(DtrDownloadRequest $dtrDownloadRequest, array $data): DtrDownloadRequest;
}