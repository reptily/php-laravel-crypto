<?php

namespace App\Core\Services;

use App\Core\DTOs\WithdrawResultDTO;
use App\Core\DTOs\WithdrawalStatusDTO;
use App\Core\Entities\CryptoBalance;
use App\Core\Repositories\CryptoBalanceRepositoryInterface;
use App\Core\Repositories\CryptoBalanceTransactionRepositoryInterface;
use App\Jobs\CheckTransactionStatus;
use App\Models\CryptoBalanceTransaction;
use InvalidArgumentException;

class CryptoBalanceService
{
    public function __construct(
        private readonly CryptoBalanceRepositoryInterface $cryptoBalanceRepository,
        private readonly CryptoBalanceTransactionRepositoryInterface $cryptoBalanceTransactionRepository,
        private readonly CryptoValidator                  $cryptoValidator,
    ) {
    }

    public function deposit(int $userId, string $currency, string $amount, string $txHash): ?CryptoBalance
    {
        $this->validateAmount($amount);

        if (!$this->cryptoValidator->txid($txHash, $currency)) {
            throw new InvalidArgumentException('Invalid transaction hash');
        }

        $balance = $this->cryptoBalanceRepository->deposit($userId, $currency, $amount, $txHash);
        
        if ($balance !== null) {
                    $transaction = $this->cryptoBalanceTransactionRepository->findByHash($txHash);
                    if ($transaction !== null) {
                        $transaction->status = CryptoBalanceTransaction::STATUS_PENDING;
                        $this->cryptoBalanceTransactionRepository->update($transaction);
                        CheckTransactionStatus::dispatch($transaction);
                    }
                }

        return $balance;
    }

    public function withdraw(int $userId, string $currency, string $amount, string $address): WithdrawResultDTO
    {
        $this->validateAmount($amount);

        if (!$this->cryptoValidator->address($address, $currency)) {
            throw new InvalidArgumentException('Invalid withdrawal address');
        }

        $result = $this->cryptoBalanceRepository->withdraw($userId, $currency, $amount, $address);
        
        if ($result->transactionId) {
                    $transaction = $this->cryptoBalanceTransactionRepository->findById($result->transactionId);
                    if ($transaction !== null) {
                        CheckTransactionStatus::dispatch($transaction);
                    }
                }

        return $result;
    }

    public function getBalance(int $userId, string $currency): ?CryptoBalance
    {
        return $this->cryptoBalanceRepository->findByUserAndCurrency($userId, $currency);
    }

    public function setWithdrawalTxHash(int $transactionId, string $txHash): void
    {
            $transaction = $this->cryptoBalanceTransactionRepository->findById($transactionId);
    
            if ($transaction === null || $transaction->type !== CryptoBalanceTransaction::TYPE_DEBIT) {
                return;
            }

            $transaction->status = CryptoBalanceTransaction::STATUS_PENDING;
            $this->cryptoBalanceTransactionRepository->update($transaction);
    
            CheckTransactionStatus::dispatch($transaction);
        }

    public function checkWithdrawalStatus(int $userId, int $transactionId): ?WithdrawalStatusDTO
    {
        $transaction = $this->cryptoBalanceTransactionRepository->findByUserIdAndTransactionId($userId, $transactionId);
        
        if ($transaction === null) {
            return null;
        }

        return new WithdrawalStatusDTO(
            status: $transaction->status,
            txHash: $transaction->txHash,
            confirmations: $transaction->status === CryptoBalanceTransaction::STATUS_COMPLETED,
        );
    }

    private function validateAmount(string $amount): void
    {
        if (bccomp($amount, '0', 18) <= 0) {
            throw new InvalidArgumentException('Amount must be positive');
        }
    }
}
