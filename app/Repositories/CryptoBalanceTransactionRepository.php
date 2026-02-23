<?php

namespace App\Repositories;

use App\Core\Repositories\CryptoBalanceTransactionRepositoryInterface;
use App\Core\Entities\CryptoBalanceTransaction as CryptoBalanceTransactionEntitiy;
use App\Mappers\CryptoBalanceTransactionMapper;
use App\Models\CryptoBalanceTransaction;

class CryptoBalanceTransactionRepository implements CryptoBalanceTransactionRepositoryInterface
{
    public function __construct(
        private readonly CryptoBalanceTransactionMapper $mapper,
    ) {
    }

    public function findById(int $id): ?CryptoBalanceTransactionEntitiy
    {
        $model = CryptoBalanceTransaction::find($id);
        return $model ? $this->mapper->toEntity($model) : null;
    }
    
    public function findByHash(string $txHash): ?CryptoBalanceTransactionEntitiy
    {
        $model = CryptoBalanceTransaction::where('tx_hash', $txHash)->first();
        return $model ? $this->mapper->toEntity($model) : null;
    }
    
    public function findByUserId(int $userId): array
    {
        $models = CryptoBalanceTransaction::where('user_id', $userId)->get();
        return array_map(fn($model) => $this->mapper->toEntity($model), $models->all());
    }
    
    public function findByUserIdAndStatus(int $userId, string $status): array
    {
        $models = CryptoBalanceTransaction::where('user_id', $userId)
            ->where('status', $status)
            ->get();
        return array_map(fn($model) => $this->mapper->toEntity($model), $models->all());
    }
    
    public function findByUserIdAndTransactionId(int $userId, int $transactionId): ?CryptoBalanceTransactionEntitiy
    {
        $model = CryptoBalanceTransaction::where('user_id', $userId)
            ->where('id', $transactionId)
            ->first();
        return $model ? $this->mapper->toEntity($model) : null;
    }
    
    public function create(CryptoBalanceTransactionEntitiy $transaction): CryptoBalanceTransactionEntitiy
    {
        $model = CryptoBalanceTransaction::create([
            'user_id' => $transaction->userId,
            'currency' => $transaction->currency,
            'amount' => $transaction->amount,
            'type' => $transaction->type,
            'reference' => $transaction->reference,
            'tx_hash' => $transaction->txHash,
            'status' => $transaction->status,
            'withdrawal_address' => $transaction->withdrawalAddress,
        ]);

        return $this->mapper->toEntity($model);
    }
    
    public function update(CryptoBalanceTransactionEntitiy $transaction): bool
    {
        $existingModel = CryptoBalanceTransaction::find($transaction->id);
        
        if ($existingModel === null) {
            return false;
        }
        
        return $existingModel->update($this->mapper->toModel($transaction));
    }
    
    public function delete(CryptoBalanceTransactionEntitiy $transaction): bool
    {
        $existingModel = CryptoBalanceTransaction::find($transaction->id);
        
        if ($existingModel === null) {
            return false;
        }
        
        return $existingModel->delete();
    }
    
    public function getPendingTransactions(): array
    {
        $models = CryptoBalanceTransaction::where('status', CryptoBalanceTransaction::STATUS_PENDING)->get();
        return array_map(fn($model) => $this->mapper->toEntity($model), $models->all());
    }
}