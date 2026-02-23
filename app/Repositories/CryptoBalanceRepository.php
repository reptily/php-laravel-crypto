<?php

namespace App\Repositories;

use App\Core\DTOs\WithdrawResultDTO;
use App\Core\Entities\CryptoBalance;
use App\Core\Repositories\CryptoBalanceRepositoryInterface;
use App\Core\Repositories\CryptoBalanceTransactionRepositoryInterface;
use App\Mappers\CryptoBalanceMapper;
use App\Models\CryptoBalance as CryptoBalanceModel;
use DomainException;
use Illuminate\Support\Facades\DB;

class CryptoBalanceRepository implements CryptoBalanceRepositoryInterface
{
    public function __construct(
        private readonly CryptoBalanceMapper $mapper,
        private readonly CryptoBalanceTransactionRepositoryInterface $cryptoBalanceTransactionRepository,
    ) {
    }

    public function findByUserAndCurrency(int $userId, string $currency): ?CryptoBalance
    {
        $model = CryptoBalanceModel::where('user_id', $userId)
            ->where('currency', $currency)
            ->first();

        if ($model === null) {
            return null;
        }

        return $this->mapper->toEntity($model);
    }

    public function deposit(int $userId, string $currency, string $amount, string $txHash): ?CryptoBalance
    {
        return DB::transaction(function () use ($userId, $currency, $amount, $txHash) {
            if ($this->cryptoBalanceTransactionRepository->findByHash($txHash) !== null) {
                return null;
            }
            
            $balance = $this->createOrGet($userId, $currency);
            $model = CryptoBalanceModel::lockForUpdate()->findOrFail($balance->id);
            $model->balance = bcadd((string) $model->balance, $amount, 18);
            $model->save();

            $this->cryptoBalanceTransactionRepository->create([
                'user_id' => $userId,
                'currency' => $currency,
                'amount' => $amount,
                'type' => CryptoBalanceTransaction::TYPE_CREDIT,
                'tx_hash' => $txHash,
                'status' => CryptoBalanceTransaction::STATUS_PENDING,
            ]);
            
            return $this->mapper->toEntity($model->fresh());
        });
    }

    public function withdraw(int $userId, string $currency, string $amount, string $address): WithdrawResultDTO
    {
        return DB::transaction(function () use ($userId, $currency, $amount, $address) {
            $balance = $this->createOrGet($userId, $currency);
            $model = CryptoBalanceModel::lockForUpdate()->findOrFail($balance->id);

            if (bccomp((string) $model->balance, $amount, 18) < 0) {
                throw new DomainException('Insufficient balance');
            }

            $model->balance = bcsub((string) $model->balance, $amount, 18);
            $model->save();

            $transaction = $this->cryptoBalanceTransactionRepository->create([
                'user_id' => $userId,
                'currency' => $currency,
                'amount' => $amount,
                'type' => CryptoBalanceTransaction::TYPE_DEBIT,
                'status' => CryptoBalanceTransaction::STATUS_PENDING,
                'withdrawal_address' => $address,
            ]);
            
            return new WithdrawResultDTO(
                balance: $this->mapper->toEntity($model->fresh()),
                transactionId: $transaction->id,
            );
        });
    }

    public function createOrGet(int $userId, string $currency): CryptoBalance
    {
        $model = CryptoBalanceModel::firstOrCreate(
            ['user_id' => $userId, 'currency' => $currency],
            ['balance' => '0']
        );

        return $this->mapper->toEntity($model);
    }
}
