<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawBalanceRequest extends FormRequest
{
    public const CURRENCY = 'currency';
    public const AMOUNT = 'amount';
    public const ADDRESS = 'address';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::CURRENCY => ['required', 'string', 'max:20'],
            self::AMOUNT => ['required', 'string', 'regex:/^\d+(\.\d{1,18})?$/'],
            self::ADDRESS => ['required', 'string', 'max:255'],
        ];
    }
}
