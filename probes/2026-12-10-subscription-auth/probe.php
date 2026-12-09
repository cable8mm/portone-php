<?php

declare(strict_types=1);

/**
 * T-070 probe: observe the subscription operations at the live PortOne V2 REST API.
 *
 * Calls one read operation of each subscription category, with and without the
 * "Authorization: PortOne {apiSecret}" header, and prints a JSON observation.
 * Success bodies are reduced to their top-level keys so no store data is recorded.
 *
 * Usage: PORTONE_API_SECRET=... php probes/2026-12-10-subscription-auth/probe.php [output.json]
 */

use GuzzleHttp\Client;

require __DIR__.'/../../vendor/autoload.php';

$secret = getenv('PORTONE_API_SECRET');
if ($secret === false || $secret === '') {
    fwrite(STDERR, "PORTONE_API_SECRET is not set.\n");
    exit(2);
}

$operations = [
    'subscription.subscription' => ['getSubscriptions', '/subscriptions'],
    'subscription.customer' => ['getSubscriptionCustomers', '/customers'],
    'subscription.product' => ['getSubscriptionProducts', '/products'],
    'subscription.discount' => ['getSubscriptionDiscounts', '/discounts'],
    'subscription.invoice' => ['getSubscriptionInvoicesAll', '/invoices'],
    'subscription.invoiceEmailTemplate' => ['getSubscriptionInvoiceEmailTemplates', '/invoice-email-templates'],
];

$http = new Client([
    'base_uri' => 'https://api.portone.io',
    'http_errors' => false,
    'connect_timeout' => 10,
    'timeout' => 30,
]);

$observe = static function (string $path, bool $authenticated) use ($http, $secret): array {
    $headers = ['Accept' => 'application/json'];
    if ($authenticated) {
        $headers['Authorization'] = 'PortOne '.$secret;
    }
    $response = $http->request('GET', $path, ['headers' => $headers]);
    $status = $response->getStatusCode();
    $decoded = json_decode((string) $response->getBody(), true);
    $result = ['status' => $status];
    if ($status >= 200 && $status < 300) {
        $result['bodyKeys'] = is_array($decoded) ? array_keys($decoded) : null;
    } else {
        $result['errorType'] = is_array($decoded) ? ($decoded['type'] ?? null) : null;
        $result['errorMessage'] = is_array($decoded) ? ($decoded['message'] ?? null) : null;
    }

    return $result;
};

$observation = [
    'observedAt' => gmdate('Y-m-d\TH:i:s\Z'),
    'origin' => 'https://api.portone.io',
    'operations' => [],
];

foreach ($operations as $category => [$operationId, $path]) {
    $withAuth = $observe($path, true);
    $withoutAuth = $observe($path, false);
    $observation['operations'][$operationId] = [
        'category' => $category,
        'method' => 'GET',
        'path' => $path,
        'withAuthentication' => $withAuth,
        'withoutAuthentication' => $withoutAuth,
        'unauthenticatedRejected' => in_array($withoutAuth['status'], [401, 403], true),
    ];
}

$json = json_encode($observation, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)."\n";
if (isset($argv[1])) {
    file_put_contents($argv[1], $json);
}
echo $json;
