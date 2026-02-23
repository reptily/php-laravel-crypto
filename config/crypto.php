<?php

return [
    'check_transaction_status' => [
        'tries' => (int) env('CRYPTO_CHECK_TX_TRIES', 50),
        'backoff' => (int) env('CRYPTO_CHECK_TX_BACKOFF', 60),
        'required_confirmations' => (int) env('CRYPTO_REQUIRED_CONFIRMATIONS', 3),
        'release_delay' => (int) env('CRYPTO_CHECK_TX_RELEASE_DELAY', 60),
    ],
    'external_services' => [
        'blockcypher' => [
            'api_host' => env('CRYPTO_BLOCKCYPHER_API_HOST', null),
        ],
    ],
];
