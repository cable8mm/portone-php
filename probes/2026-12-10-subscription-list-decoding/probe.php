<?php

declare(strict_types=1);

/**
 * T-071 probe: decode live subscription list responses through the library.
 *
 * Calls every subscription list operation with a page argument, synchronously and
 * asynchronously, and prints only the result type and item count (no store data).
 *
 * Usage: PORTONE_API_SECRET=... STORE_ID=... php probes/2026-12-10-subscription-list-decoding/probe.php [output.json]
 */

use Cable8mm\PortonePhp\Client\PortOneClient;
use Cable8mm\PortonePhp\Exception\PortOneException;

require __DIR__.'/../../vendor/autoload.php';

$secret = getenv('PORTONE_API_SECRET');
if ($secret === false || $secret === '') {
    fwrite(STDERR, "PORTONE_API_SECRET is not set.\n");
    exit(2);
}

$client = new PortOneClient($secret);
$page = ['number' => 0, 'size' => 1];
$calls = [
    'getSubscriptions' => [$client->subscription, ['page' => $page]],
    'getSubscriptionCustomers' => [$client->subscription->customer, ['page' => $page]],
    'getSubscriptionProducts' => [$client->subscription->product, ['page' => $page]],
    'getSubscriptionDiscounts' => [$client->subscription->discount, ['page' => $page]],
    'getSubscriptionInvoicesAll' => [$client->subscription->invoice, ['page' => $page]],
    // A call with no fields sends requestBody=[] and is rejected with 400, so the store is named.
    'getSubscriptionInvoiceStats' => [$client->subscription->invoice, ['storeId' => (string) getenv('STORE_ID')]],
    'getSubscriptionInvoiceEmailTemplates' => [$client->subscription->invoiceEmailTemplate, ['page' => $page]],
];

$observe = static function (callable $call): array {
    try {
        $result = $call();

        return [
            'status' => 'success',
            'resultType' => $result::class,
            'itemCount' => isset($result->items) ? count($result->items) : null,
        ];
    } catch (PortOneException $exception) {
        return [
            'status' => 'failure',
            'exception' => $exception::class,
            'statusCode' => $exception->status,
            'errorType' => $exception->errorType,
        ];
    }
};

$observation = ['observedAt' => gmdate('Y-m-d\TH:i:s\Z'), 'origin' => 'https://api.portone.io', 'operations' => []];
$failed = false;
foreach ($calls as $operationId => [$target, $arguments]) {
    $sync = $observe(fn () => $target->{$operationId}(...$arguments));
    $async = $observe(fn () => $target->{$operationId.'Async'}(...$arguments)->wait());
    $failed = $failed || $sync['status'] !== 'success' || $async != $sync;
    $observation['operations'][$operationId] = ['sync' => $sync, 'async' => $async];
}
$observation['status'] = $failed ? 'failed' : 'observed';

$json = json_encode($observation, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n";
if (isset($argv[1])) {
    file_put_contents($argv[1], $json);
}
echo $json;
exit($failed ? 1 : 0);
