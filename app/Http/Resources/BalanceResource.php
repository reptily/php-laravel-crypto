<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BalanceResource extends JsonResource
{
    public const BALANCE = 'balance';
    public const CURRENCY = 'currency';

    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            self::BALANCE => $this->resource[self::BALANCE],
            self::CURRENCY => $this->resource[self::CURRENCY],
        ];
    }
}
