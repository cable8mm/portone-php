<?php

declare(strict_types=1);

// Router for `php -S 127.0.0.1:8080 receiver.php`. Verifies each POST with the
// real webhook secret and appends the raw capture to SUBWH_CAPTURE_FILE (kept
// outside the repository; observation.json holds the sanitized result).

use Cable8mm\PortonePhp\Webhook\WebhookVerifier;

require __DIR__.'/../../vendor/autoload.php';

Dotenv\Dotenv::createImmutable(__DIR__.'/../..')->safeLoad();

$captureFile = getenv('SUBWH_CAPTURE_FILE') ?: sys_get_temp_dir().'/subwh-captures.jsonl';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(200);
    echo "ok\n";

    return true;
}

$body = (string) file_get_contents('php://input');
$headers = array_change_key_case(getallheaders() ?: [], CASE_LOWER);
$record = [
    'receivedAt' => gmdate('c'),
    'path' => $_SERVER['REQUEST_URI'] ?? '',
    'headers' => [
        'webhook-id' => $headers['webhook-id'] ?? null,
        'webhook-timestamp' => $headers['webhook-timestamp'] ?? null,
        'webhook-signature' => $headers['webhook-signature'] ?? null,
        'content-type' => $headers['content-type'] ?? null,
    ],
    'body' => $body,
];

try {
    $secret = $_ENV['PORTONE_WEBHOOK_SECRET'] ?? getenv('PORTONE_WEBHOOK_SECRET');
    $webhook = (new WebhookVerifier((string) $secret))->verify(
        $body,
        $record['headers']['webhook-id'],
        $record['headers']['webhook-signature'],
        $record['headers']['webhook-timestamp'],
    );
    $record['verified'] = true;
    $record['resultClass'] = $webhook::class;
} catch (Throwable $exception) {
    $record['verified'] = false;
    $record['error'] = $exception::class.': '.$exception->getMessage();
}

file_put_contents($captureFile, json_encode($record, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).PHP_EOL, FILE_APPEND | LOCK_EX);
http_response_code(200);
echo "ok\n";

return true;
