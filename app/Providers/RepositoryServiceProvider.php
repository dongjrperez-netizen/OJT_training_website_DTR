<?php

namespace App\Providers;

use App\Repositories\Contracts\DtrDownloadRequestRepositoryInterface;
use App\Repositories\Contracts\TimeLogRepositoryInterface;
use App\Repositories\DtrDownloadRequestRepository;
use App\Repositories\TimeLogRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            DtrDownloadRequestRepositoryInterface::class,
            DtrDownloadRequestRepository::class,
        );

        $this->app->bind(
            TimeLogRepositoryInterface::class,
            TimeLogRepository::class,
        );
    }
}