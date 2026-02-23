<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CryptoBalanceTransaction extends Model
{
    protected $table = 'crypto_balance_transactions';

    public const TYPE_CREDIT = 'credit';
    public const TYPE_DEBIT = 'debit';

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'currency',
        'amount',
        'type',
        'reference',
        'tx_hash',
        'status',
        'withdrawal_address',
    ];

    protected $casts = [
        'amount' => 'decimal:18',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
