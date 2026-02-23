<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WithdrawalStatusResource extends JsonResource
{
    public const STATUS = 'status';
    public const TX_HASH = 'tx_hash';
    public const CONFIRMATIONS = 'confirmations';

    public function toArray(Request $request): array
    {
        return [
            self::STATUS => $this->resource[self::STATUS],
            self::TX_HASH => $this->resource[self::TX_HASH] ?? null,
            self::CONFIRMATIONS => $this->resource[self::CONFIRMATIONS] ?? null,
        ];
    }
}