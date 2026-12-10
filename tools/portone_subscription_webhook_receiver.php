<?php

declare(strict_types=1);

// Router for `php -S 127.0.0.1:8080`, started by portone_subscription_webhook_probe.php.
// Verifies each POST with WebhookVerifier and appends the result to SUBSCRIPTION_WEBHOOK_CAPTURE_FILE.

use Cable8mm\PortonePhp\Webhook\WebhookVerifier;
use Dotenv\Dotenv;

require __DIR__.'/../vendor/autoload.php';

Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    echo "ok\n";

    return true;
}

$body = (string) file_get_contents('php://input');
$headers = array_change_key_case(getallheaders() ?: [], CASE_LOWER);
$record = ['receivedAt' => gmdate('c'), 'body' => $body];

try {
    $webhook = (new WebhookVerifier((string) ($_ENV['PORTONE_WEBHOOK_SECRET'] ?? '')))->verify(
        $body,
        $headers['webhook-id'] ?? null,
        $headers['webhook-signature'] ?? null,
        $headers['webhook-timestamp'] ?? null,
    );
    $record['verified'] = true;
    $record['resultClass'] = $webhook::class;
    $record['dataClass'] = property_exists($webhook, 'data') && is_object($webhook->data) ? $webhook->data::class : null;
} catch (Throwable $exception) {
    $record['verified'] = false;
    $record['exception'] = $exception::class;
}

file_put_contents(
    (string) getenv('SUBSCRIPTION_WEBHOOK_CAPTURE_FILE'),
    json_encode($record, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).PHP_EOL,
    FILE_APPEND | LOCK_EX,
);
echo "ok\n";

return true;
