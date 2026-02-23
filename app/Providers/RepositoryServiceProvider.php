<?php

namespace App\Providers;

use App\Core\Repositories\CryptoBalanceRepositoryInterface;
use App\Core\Repositories\CryptoBalanceTransactionRepositoryInterface;
use App\Repositories\CryptoBalanceRepository;
use App\Repositories\CryptoBalanceTransactionRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CryptoBalanceTransactionRepositoryInterface::class,
            CryptoBalanceTransactionRepository::class
        );

        $this->app->bind(
            CryptoBalanceRepositoryInterface::class,
            CryptoBalanceRepository::class
        );
    }
}