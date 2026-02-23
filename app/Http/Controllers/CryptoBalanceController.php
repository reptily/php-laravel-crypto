<?php

namespace App\Http\Controllers;

use App\Core\Services\CryptoBalanceService;
use App\Http\Requests\ConfirmWithdrawalRequest;
use App\Http\Requests\DepositBalanceRequest;
use App\Http\Requests\WithdrawBalanceRequest;
use App\Http\Resources\BalanceResource;
use App\Http\Resources\ErrorResource;
use App\Http\Resources\WithdrawResource;
use App\Http\Resources\WithdrawalStatusResource;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\Resources\Json\JsonResource;
use InvalidArgumentException;

class CryptoBalanceController extends Controller
{
    public function __construct(
        private readonly CryptoBalanceService $cryptoBalanceService,
    ) {
    }

    public function deposit(DepositBalanceRequest $request, int $userId): JsonResource
    {
        try {
            $balance = $this->cryptoBalanceService->deposit(
                $userId,
                $request->validated(DepositBalanceRequest::CURRENCY),
                $request->validated(DepositBalanceRequest::AMOUNT),
                $request->validated(DepositBalanceRequest::TX_HASH),
            );

            if ($balance === null) {
                $balance = $this->cryptoBalanceService->getBalance(
                    $userId,
                    $request->validated(DepositBalanceRequest::CURRENCY)
                );
            }

            return new BalanceResource([
                BalanceResource::BALANCE => $balance->balance ?? '0',
                BalanceResource::CURRENCY => $request->validated(DepositBalanceRequest::CURRENCY),
            ]);
        } catch (InvalidArgumentException $exception) {
            return new ErrorResource([ErrorResource::MESSAGE => $exception->getMessage()]);
        }
    }

    public function withdraw(WithdrawBalanceRequest $request, int $userId): JsonResource
    {
        try {
            $result = $this->cryptoBalanceService->withdraw(
                $userId,
                $request->validated(WithdrawBalanceRequest::CURRENCY),
                $request->validated(WithdrawBalanceRequest::AMOUNT),
                $request->validated(WithdrawBalanceRequest::ADDRESS),
            );

            return new WithdrawResource([
                WithdrawResource::BALANCE => $result->balance->balance,
                WithdrawResource::CURRENCY => $result->balance->currency,
                WithdrawResource::TRANSACTION_ID => $result->transactionId,
            ]);
        } catch (DomainException|InvalidArgumentException $exception) {
            return new ErrorResource([ErrorResource::MESSAGE => $exception->getMessage()]);
        }
    }

    public function checkWithdrawalStatus(int $userId, int $transactionId): JsonResource
    {
        try {
            $status = $this->cryptoBalanceService->checkWithdrawalStatus($userId, $transactionId);
            
            if ($status === null) {
                return new ErrorResource([ErrorResource::MESSAGE => 'Transaction not found']);
            }

            return new WithdrawalStatusResource([
                WithdrawalStatusResource::STATUS => $status->status,
                WithdrawalStatusResource::TX_HASH => $status->txHash,
                WithdrawalStatusResource::CONFIRMATIONS => $status->confirmations,
            ]);
        } catch (DomainException|InvalidArgumentException $exception) {
            return new ErrorResource([ErrorResource::MESSAGE => $exception->getMessage()]);
        }
    }

    public function confirmWithdrawal(ConfirmWithdrawalRequest $request, int $userId, int $transactionId): Response
    {
        $this->cryptoBalanceService->setWithdrawalTxHash(
            $transactionId,
            $request->validated(ConfirmWithdrawalRequest::TX_HASH),
        );

        return response()->noContent();
    }

    public function show(Request $request, int $userId, string $currency): JsonResource
    {
        $balance = $this->cryptoBalanceService->getBalance($userId, $currency);

        if ($balance === null) {
            return new BalanceResource([
                BalanceResource::BALANCE => '0',
                BalanceResource::CURRENCY => $currency,
            ]);
        }

        return new BalanceResource([
            BalanceResource::BALANCE => $balance->balance,
            BalanceResource::CURRENCY => $balance->currency,
        ]);
    }
}
