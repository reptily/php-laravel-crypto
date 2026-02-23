<?php

namespace App\Services\External;

use App\Core\Services\BlockchainServiceInterface;
use App\Core\Services\CryptoValidator;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

class BlockCypherService implements BlockchainServiceInterface
{
    private string $url;

    public function __construct(
        private readonly CryptoValidator $cryptoValidator,
    ) {
        $this->url = Config::get('crypto.external_services.blockcypher.api_host', null);
    }

    public function getConfirmations(string $txHash, string $currency): int
    {
        if (!$this->cryptoValidator->txid($txHash, $currency)) {
            throw new InvalidArgumentException('Invalid withdrawal tx hash');
        }

        $url = sprintf(
            '%s/v1/%s/main/txs/%s',
            $this->url,
            $currency,
            $txHash,
        );

        $response = Http::get($url);
        if ($response->failed()) {
            return 0;
        }

        $data = $response->json();
        if ($data !== null && isset($data['confirmations'])) {
            return (int) $data['confirmations'];
        }

        return 0;
    }
}