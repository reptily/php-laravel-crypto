<?php

use App\Http\Controllers\CryptoBalanceController;
use Illuminate\Support\Facades\Route;

Route::prefix('users/{userId}/balance')->group(function () {
    Route::post('deposit', [CryptoBalanceController::class, 'deposit']);
    Route::post('withdraw', [CryptoBalanceController::class, 'withdraw']);
    Route::get('{currency}', [CryptoBalanceController::class, 'show']);
});

Route::prefix('users/{userId}/withdrawals')->group(function () {
    Route::post('{transactionId}/confirm', [CryptoBalanceController::class, 'confirmWithdrawal']);
    Route::get('{transactionId}/status', [CryptoBalanceController::class, 'checkWithdrawalStatus']);
});
