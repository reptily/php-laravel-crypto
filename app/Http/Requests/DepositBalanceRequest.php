<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepositBalanceRequest extends FormRequest
{
    public const CURRENCY = 'currency';
    public const AMOUNT = 'amount';
    public const TX_HASH = 'tx_hash';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::CURRENCY => ['required', 'string', 'max:20'],
            self::AMOUNT => ['required', 'string', 'regex:/^\d+(\.\d{1,18})?$/'],
            self::TX_HASH => ['required', 'string', 'max:128'],
        ];
    }
}
