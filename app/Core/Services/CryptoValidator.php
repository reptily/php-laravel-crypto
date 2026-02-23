<?php

namespace App\Core\Services;

class CryptoValidator
{
    private const ADDRESS_PATTERNS = [
        'BTC' => '/^[13][a-km-zA-HJ-NP-Z1-9]{25,34}$|^bc1[a-zA-HJ-NP-Z0-9]{25,89}$/',
        'ETH' => '/^0x[a-fA-F0-9]{40}$/',
    ];

    private const TX_PATTERNS = [
        'BTC' => '/^[a-fA-F0-9]{64}$/',
        'ETH' => '/^0x[a-fA-F0-9]{64}$/',
    ];

    public function address(string $address, string $currency): bool
    {
        $pattern = self::ADDRESS_PATTERNS[$currency] ?? null;

        return $pattern && preg_match($pattern, $address);
    }

    public function txid(string $txid, string $currency): bool
    {
        $pattern = self::TX_PATTERNS[$currency] ?? null;

        if ($pattern === null) {
            return false;
        }

        return (bool) preg_match($pattern, $txid);
    }
}
