<?php

namespace App\Core\Repositories;

use App\Core\Entities\CryptoBalanceTransaction;

interface CryptoBalanceTransactionRepositoryInterface
{
    public function findById(int $id): ?CryptoBalanceTransaction;    
    public function findByHash(string $txHash): ?CryptoBalanceTransaction;    
    public function findByUserId(int $userId): array;    
    public function findByUserIdAndStatus(int $userId, string $status): array;    
    public function findByUserIdAndTransactionId(int $userId, int $transactionId): ?CryptoBalanceTransaction;    
    public function create(CryptoBalanceTransaction $transaction): CryptoBalanceTransaction;    
    public function update(CryptoBalanceTransaction $transaction): bool;    
    public function delete(CryptoBalanceTransaction $transaction): bool;    
    public function getPendingTransactions(): array;
}