<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmWithdrawalRequest extends FormRequest
{
    public const TX_HASH = 'tx_hash';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::TX_HASH => ['required', 'string', 'max:128'],
        ];
    }
}
