<?php

namespace App\Core\Repositories;

use App\Core\DTOs\WithdrawResultDTO;
use App\Core\Entities\CryptoBalance;
use App\Models\CryptoBalanceTransaction;

interface CryptoBalanceRepositoryInterface
{
    public function findByUserAndCurrency(int $userId, string $currency): ?CryptoBalance;
    public function deposit(int $userId, string $currency, string $amount, string $txHash): ?CryptoBalance;
    public function withdraw(int $userId, string $currency, string $amount, string $address): WithdrawResultDTO;
    public function createOrGet(int $userId, string $currency): CryptoBalance;
}


