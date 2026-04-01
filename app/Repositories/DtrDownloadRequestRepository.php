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
        return DtrDownloadRequest::with(['trainee.department', 'reviewer'])
            ->where('status', 'pending')
            ->latest()
            ->get()
            ->map(function ($request) {
                if ($request->trainee) {
                    $request->trainee->name = trim("{$request->trainee->first_name} {$request->trainee->middle_name} {$request->trainee->last_name}");
                }
                return $request;
            });
    }

    public function getPendingRequestsForTrainees(array $traineeIds): Collection
    {
        return DtrDownloadRequest::with(['trainee.department', 'reviewer'])
            ->whereIn('trainee_id', $traineeIds)
            ->where('status', 'pending')
            ->latest()
            ->get()
            ->map(function ($request) {
                if ($request->trainee) {
                    $request->trainee->name = trim("{$request->trainee->first_name} {$request->trainee->middle_name} {$request->trainee->last_name}");
                }
                return $request;
            });
    }

    public function update(DtrDownloadRequest $dtrDownloadRequest, array $data): DtrDownloadRequest
    {
        $dtrDownloadRequest->update($data);

        return $dtrDownloadRequest->fresh();
    }
}