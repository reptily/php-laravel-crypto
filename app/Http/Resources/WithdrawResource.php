<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WithdrawResource extends JsonResource
{
    public const BALANCE = 'balance';
    public const CURRENCY = 'currency';
    public const TRANSACTION_ID = 'transaction_id';

    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            self::BALANCE => $this->resource[self::BALANCE],
            self::CURRENCY => $this->resource[self::CURRENCY],
            self::TRANSACTION_ID => $this->resource[self::TRANSACTION_ID],
        ];
    }
}
