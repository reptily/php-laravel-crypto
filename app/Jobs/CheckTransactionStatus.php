<?php

namespace App\Jobs;

use App\Core\Services\BlockchainServiceInterface;
use App\Models\CryptoBalanceTransaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Throwable;

class CheckTransactionStatus implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries;
    public int $backoff;
    public int $requiredConfirmations;
    public int $releaseDelay;

    public function __construct(
        protected CryptoBalanceTransaction $transaction,
    ) {
        $this->tries = Config::get('crypto.check_transaction_status.tries', 50);
        $this->backoff = Config::get('crypto.check_transaction_status.backoff', 60);
        $this->requiredConfirmations = Config::get('crypto.check_transaction_status.required_confirmations', 3);
        $this->releaseDelay = Config::get('crypto.check_transaction_status.release_delay', 60);
    }

    public function handle(BlockchainServiceInterface $blockchain): void
    {
        if ($this->transaction->status !== CryptoBalanceTransaction::STATUS_PENDING) {
            return;
        }

        if ($this->transaction->tx_hash === null) {
            return;
        }

        $confirmations = $blockchain->getConfirmations(
            $this->transaction->tx_hash,
            $this->transaction->currency
        );

        if ($confirmations >= $this->requiredConfirmations) {
            $this->transaction->update(['status' => CryptoBalanceTransaction::STATUS_COMPLETED]);
            return;
        }

        $this->release($this->releaseDelay);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error(sprintf('failed job tx_hash: %s message: %s',
            $this->transaction->tx_hash,
            $exception->getMessage()
        ));

        $this->transaction->update(['status' => CryptoBalanceTransaction::STATUS_REJECTED]);
    }
}
