<?php

declare(strict_types=1);

/**
 * T-072 probe: observe how the live PortOne V2 REST API answers empty request bodies.
 *
 * Sends the same request with each empty-body shape and prints status and error type only.
 * Mutating operations target a non-existent id, so nothing can change.
 *
 * Usage: PORTONE_API_SECRET=... php probes/2026-12-10-empty-request-body/probe.php [output.json]
 */

use GuzzleHttp\Client;

require __DIR__.'/../../vendor/autoload.php';

$secret = getenv('PORTONE_API_SECRET');
if ($secret === false || $secret === '') {
    fwrite(STDERR, "PORTONE_API_SECRET is not set.\n");
    exit(2);
}

$http = new Client([
    'base_uri' => 'https://api.portone.io',
    'http_errors' => false,
    'connect_timeout' => 10,
    'timeout' => 30,
    'headers' => ['Authorization' => 'PortOne '.$secret],
]);

$cases = [
    'getSubscriptions query' => ['GET', '/subscriptions', [
        'requestBody=[]' => ['query' => ['requestBody' => '[]']],
        'requestBody={}' => ['query' => ['requestBody' => '{}']],
        'no requestBody' => [],
    ]],
    'getPayments query' => ['GET', '/payments', [
        'requestBody=[]' => ['query' => ['requestBody' => '[]']],
        'requestBody={}' => ['query' => ['requestBody' => '{}']],
        'no requestBody' => [],
    ]],
    'updateSubscriptionCustomer body' => ['PATCH', '/customers/probe-nonexistent-customer', [
        'body []' => ['body' => '[]', 'headers' => ['Content-Type' => 'application/json']],
        'body {}' => ['body' => '{}', 'headers' => ['Content-Type' => 'application/json']],
    ]],
    'chargeTestSubscription body' => ['POST', '/subscriptions/probe-nonexistent-subscription/charge-test', [
        'body []' => ['body' => '[]', 'headers' => ['Content-Type' => 'application/json']],
        'body {}' => ['body' => '{}', 'headers' => ['Content-Type' => 'application/json']],
    ]],
];

$observation = ['observedAt' => gmdate('Y-m-d\TH:i:s\Z'), 'origin' => 'https://api.portone.io', 'cases' => []];
foreach ($cases as $label => [$method, $path, $variants]) {
    foreach ($variants as $variant => $options) {
        $response = $http->request($method, $path, $options);
        $decoded = json_decode((string) $response->getBody(), true);
        $status = $response->getStatusCode();
        $observation['cases'][$label][$variant] = [
            'method' => $method,
            'path' => $path,
            'status' => $status,
            'errorType' => $status >= 300 && is_array($decoded) ? ($decoded['type'] ?? null) : null,
        ];
    }
}

$json = json_encode($observation, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n";
if (isset($argv[1])) {
    file_put_contents($argv[1], $json);
}
echo $json;
