<?php

declare(strict_types=1);

// T-074 live E2E: PortOne delivers Customer.*, Subscription.*, and Invoice.*
// webhooks for a test-store subscription to a local receiver (started here on
// 127.0.0.1:8080, reached through the running ngrok endpoint registered as the
// V2 test webhook URL), and WebhookVerifier returns the typed result of each family.

use Cable8mm\PortonePhp\Client\BillingKeyClient;
use Cable8mm\PortonePhp\Client\SubscriptionClient;
use Cable8mm\PortonePhp\Client\SubscriptionCustomerClient;
use Cable8mm\PortonePhp\Client\SubscriptionProductClient;
use Cable8mm\PortonePhp\Webhook\WebhookCustomer;
use Cable8mm\PortonePhp\Webhook\WebhookCustomerData;
use Cable8mm\PortonePhp\Webhook\WebhookInvoice;
use Cable8mm\PortonePhp\Webhook\WebhookInvoiceData;
use Cable8mm\PortonePhp\Webhook\WebhookSubscription;
use Cable8mm\PortonePhp\Webhook\WebhookSubscriptionData;
use Dotenv\Dotenv;

require __DIR__.'/../vendor/autoload.php';

Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

function env(string $name): string
{
    $value = $_ENV[$name] ?? getenv($name);
    if (! is_string($value) || $value === '') {
        throw new RuntimeException($name.' is not set in .env.');
    }

    return $value;
}

$tunnels = @file_get_contents('http://localhost:4040/api/tunnels');
if ($tunnels === false) {
    fwrite(STDERR, 'ngrok is not running. Start the endpoint registered as the V2 test webhook URL (ngrok start --all, upstream 8080).'.PHP_EOL);
    exit(1);
}

$captureFile = tempnam(sys_get_temp_dir(), 'subwh-e2e-');
$server = proc_open(
    [PHP_BINARY, '-S', '127.0.0.1:8080', __DIR__.'/portone_subscription_webhook_receiver.php'],
    [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
    $pipes,
    dirname(__DIR__),
    ['SUBSCRIPTION_WEBHOOK_CAPTURE_FILE' => $captureFile] + getenv(),
);
sleep(1);
if (@file_get_contents('http://127.0.0.1:8080/') !== "ok\n") {
    fwrite(STDERR, 'Could not start the receiver on 127.0.0.1:8080 (port in use?).'.PHP_EOL);
    exit(1);
}

$apiSecret = env('PORTONE_API_SECRET');
$suffix = bin2hex(random_bytes(4));
$customerId = 'portone-php-e2e-customer-'.$suffix;
$productId = 'portone-php-e2e-product-'.$suffix;
$subscriptionId = 'portone-php-e2e-subscription-'.$suffix;
$customers = new SubscriptionCustomerClient($apiSecret);
$subscriptions = new SubscriptionClient($apiSecret);
$products = new SubscriptionProductClient($apiSecret);
$exitCode = 0;

try {
    $issued = (new BillingKeyClient($apiSecret))->issueBillingKey(
        ['card' => ['credential' => [
            'number' => env('PORTONE_E2E_CARD_NUMBER'),
            'expiryYear' => env('PORTONE_E2E_CARD_EXPIRY_YEAR'),
            'expiryMonth' => env('PORTONE_E2E_CARD_EXPIRY_MONTH'),
            'birthOrBusinessRegistrationNumber' => env('PORTONE_E2E_BIRTH_OR_BUSINESS_NUMBER'),
            'passwordTwoDigits' => env('PORTONE_E2E_PASSWORD_TWO_DIGITS'),
        ]]],
        null,
        env('PORTONE_E2E_CHANNEL_GROUP_ID'),
        null,
        'portone-php-subscription-webhook-e2e',
        null,
        null,
        true,
    );
    $customers->createSubscriptionCustomer(id: $customerId, name: 'portone-php e2e', billingKey: $issued->billingKeyInfo->billingKey);
    $products->createSubscriptionProduct(id: $productId, name: 'portone-php e2e product', pricingType: 'RECURRING', interval: ['unit' => 'MONTH', 'count' => 1], amount: 1000, currency: 'KRW');
    $subscriptions->createSubscription(id: $subscriptionId, customerId: $customerId, items: [['productId' => $productId, 'quantity' => 1]], sendInvoiceEmail: false);
    sleep(10);
    $subscriptions->chargeTestSubscription(subscriptionId: $subscriptionId, simulateFailure: true);
    sleep(10);
    $subscriptions->cancelSubscription(subscriptionId: $subscriptionId);
    $customers->revokeSubscriptionCustomerPaymentMethod(customerId: $customerId, reason: 'portone-php e2e cleanup');
    $products->archiveSubscriptionProduct(productId: $productId);

    $expected = [
        'Customer.Created' => [WebhookCustomer::class, WebhookCustomerData::class],
        'Subscription.Activated' => [WebhookSubscription::class, WebhookSubscriptionData::class],
        'Invoice.Paid' => [WebhookInvoice::class, WebhookInvoiceData::class],
        'Invoice.PaymentFailed' => [WebhookInvoice::class, WebhookInvoiceData::class],
        'Subscription.Ended' => [WebhookSubscription::class, WebhookSubscriptionData::class],
    ];
    $received = [];
    $deadline = time() + 90;
    while (time() < $deadline && count(array_intersect_key($received, $expected)) < count($expected)) {
        sleep(3);
        foreach (file($captureFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            $capture = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
            if (! str_contains($capture['body'], $suffix)) {
                continue;
            }
            $type = json_decode($capture['body'], true)['type'] ?? '';
            $received[$type] = [
                'verified' => $capture['verified'],
                'resultClass' => $capture['resultClass'] ?? null,
                'dataClass' => $capture['dataClass'] ?? null,
            ];
        }
    }
    ksort($received);

    $checks = [];
    foreach ($expected as $type => [$webhookClass, $dataClass]) {
        $got = $received[$type] ?? null;
        $passed = $got !== null && $got['verified'] === true && $got['resultClass'] === $webhookClass && $got['dataClass'] === $dataClass;
        $checks[$type] = $passed ? 'pass' : 'fail';
        if (! $passed) {
            $exitCode = 1;
        }
    }

    $record = [
        'observedAt' => gmdate('c'),
        'origin' => 'https://api.portone.io',
        'checks' => $checks,
        'received' => $received,
    ];
    file_put_contents(
        __DIR__.'/../tests/fixtures/subscription-webhook-e2e-observations.json',
        json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR).PHP_EOL,
    );
    echo json_encode($checks, JSON_PRETTY_PRINT).PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class.': '.$exception->getMessage().PHP_EOL);
    $exitCode = 1;
} finally {
    proc_terminate($server);
    @unlink($captureFile);
}

exit($exitCode);
