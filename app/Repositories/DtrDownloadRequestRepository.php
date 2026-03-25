<?php

namespace App\Repositories;

use App\Models\DtrDownloadRequest;
use App\Repositories\Contracts\DtrDownloadRequestRepositoryInterface;
use Illuminate\Support\Collection;

class DtrDownloadRequestRepository implements DtrDownloadRequestRepositoryInterface
{
    public function create(array $data): DtrDownloadRequest
    {
        return DtrDownloadRequest::create($data);
    }

    public function getPendingRequests(): Collection
    {
        return DtrDownloadRequest::with(['trainee', 'reviewer'])
            ->where('status', 'pending')
            ->latest()
            ->get();
    }

    public function getPendingRequestsForTrainees(array $traineeIds): Collection
    {
        return DtrDownloadRequest::with(['trainee', 'reviewer'])
            ->whereIn('trainee_id', $traineeIds)
            ->where('status', 'pending')
            ->latest()
            ->get();
    }

    public function update(DtrDownloadRequest $dtrDownloadRequest, array $data): DtrDownloadRequest
    {
        $dtrDownloadRequest->update($data);

        return $dtrDownloadRequest->fresh();
    }
}