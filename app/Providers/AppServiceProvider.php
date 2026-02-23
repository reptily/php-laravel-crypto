<?php

namespace App\Providers;

use App\Core\Repositories\CryptoBalanceRepositoryInterface;
use App\Core\Services\BlockchainServiceInterface;
use App\Repositories\CryptoBalanceRepository;
use App\Services\BlockchainService;
use App\Services\External\BlockCypherService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BlockchainServiceInterface::class, BlockCypherService::class);
    }

    public function boot(): void
    {
    }
}
