<?php

declare(strict_types=1);

// Drives a test-store subscription through its lifecycle so PortOne sends the
// Customer.*, Subscription.*, and Invoice.* webhooks to receiver.php (exposed
// through the ngrok endpoint registered as the V2 test webhook URL), then writes
// a sanitized observation.json from the captures.
//
// Usage: SUBWH_CAPTURE_FILE=/path/captures.jsonl php probe.php

use Cable8mm\PortonePhp\Client\BillingKeyClient;
use Cable8mm\PortonePhp\Client\SubscriptionClient;
use Cable8mm\PortonePhp\Client\SubscriptionCustomerClient;
use Cable8mm\PortonePhp\Client\SubscriptionDiscountClient;
use Cable8mm\PortonePhp\Client\SubscriptionInvoiceClient;
use Cable8mm\PortonePhp\Client\SubscriptionProductClient;
use Cable8mm\PortonePhp\Exception\PortOneException;
use Dotenv\Dotenv;

require __DIR__.'/../../vendor/autoload.php';

Dotenv::createImmutable(__DIR__.'/../..')->safeLoad();

function env(string $name, bool $required = true): ?string
{
    $value = $_ENV[$name] ?? getenv($name);
    if (! is_string($value) || $value === '') {
        if ($required) {
            throw new RuntimeException($name.' is not set.');
        }

        return null;
    }

    return $value;
}

$captureFile = env('SUBWH_CAPTURE_FILE');
$apiSecret = env('PORTONE_API_SECRET');
$suffix = bin2hex(random_bytes(4));
$steps = [];

$step = static function (string $name, callable $call) use (&$steps): mixed {
    $startedAt = gmdate('c');
    try {
        $result = $call();
        $steps[] = ['step' => $name, 'startedAt' => $startedAt, 'status' => 'success'];
        echo "[ok] {$name}".PHP_EOL;

        return $result;
    } catch (Throwable $exception) {
        $steps[] = ['step' => $name, 'startedAt' => $startedAt, 'status' => 'failure', 'exception' => $exception::class, 'message' => $exception->getMessage(), 'httpStatus' => $exception instanceof PortOneException ? $exception->status : null, 'errorType' => $exception instanceof PortOneException ? $exception->errorType : null];
        echo "[fail] {$name}: ".$exception::class.' '.$exception->getMessage().' '.($exception instanceof PortOneException ? $exception->status.' '.$exception->errorType.' '.substr((string) $exception->responseBody, 0, 300) : '').PHP_EOL;

        return null;
    }
};
$pause = static function (int $seconds): void {
    sleep($seconds);
};

$billingKeys = new BillingKeyClient($apiSecret);
$customers = new SubscriptionCustomerClient($apiSecret);
$products = new SubscriptionProductClient($apiSecret);
$discounts = new SubscriptionDiscountClient($apiSecret);
$subscriptions = new SubscriptionClient($apiSecret);
$invoices = new SubscriptionInvoiceClient($apiSecret);

$credential = [
    'number' => env('PORTONE_E2E_CARD_NUMBER'),
    'expiryYear' => env('PORTONE_E2E_CARD_EXPIRY_YEAR'),
    'expiryMonth' => env('PORTONE_E2E_CARD_EXPIRY_MONTH'),
];
if (($birth = env('PORTONE_E2E_BIRTH_OR_BUSINESS_NUMBER', false)) !== null) {
    $credential['birthOrBusinessRegistrationNumber'] = $birth;
}
if (($pw = env('PORTONE_E2E_PASSWORD_TWO_DIGITS', false)) !== null) {
    $credential['passwordTwoDigits'] = $pw;
}

$issued = $step('issueBillingKey', fn () => $billingKeys->issueBillingKey(
    ['card' => ['credential' => $credential]],
    null,
    env('PORTONE_E2E_CHANNEL_GROUP_ID'),
    null,
    'portone-php-subscription-webhook-'.$suffix,
    null,
    null,
    true,
    null,
));
$billingKey = $issued?->billingKeyInfo?->billingKey;
if (! is_string($billingKey)) {
    throw new RuntimeException('No billing key; stopping.');
}

$customerId = 'portone-php-subwh-customer-'.$suffix;
$productId = 'portone-php-subwh-product-'.$suffix;
$discountId = 'portone-php-subwh-discount-'.$suffix;
$subscriptionId = 'portone-php-subwh-subscription-'.$suffix;

$step('createSubscriptionCustomer', fn () => $customers->createSubscriptionCustomer(id: $customerId, name: 'portone-php probe', billingKey: $billingKey));
$pause(5);
$step('updateSubscriptionCustomer', fn () => $customers->updateSubscriptionCustomer(customerId: $customerId, memo: 'probe update'));
$step('createSubscriptionProduct', fn () => $products->createSubscriptionProduct(id: $productId, name: 'portone-php probe product', pricingType: 'RECURRING', interval: ['unit' => 'MONTH', 'count' => 1], amount: 1000, currency: 'KRW'));
$step('createSubscriptionDiscount', fn () => $discounts->createSubscriptionDiscount(id: $discountId, name: 'portone-php probe discount', type: 'AMOUNT', value: 100, currency: 'KRW'));
$step('createSubscription', fn () => $subscriptions->createSubscription(id: $subscriptionId, customerId: $customerId, items: [['productId' => $productId, 'quantity' => 1]], sendInvoiceEmail: false));
$pause(20);
$step('updateSubscription', fn () => $subscriptions->updateSubscription(subscriptionId: $subscriptionId, memo: 'probe update'));
$step('addSubscriptionDiscount', fn () => $subscriptions->addSubscriptionDiscount(subscriptionId: $subscriptionId, discountId: $discountId, appliesTo: ['type' => 'SUBSCRIPTION'], duration: ['type' => 'ONCE']));
$pause(5);
$step('removeSubscriptionDiscount', fn () => $subscriptions->removeSubscriptionDiscount(subscriptionId: $subscriptionId, discountId: $discountId));
$step('chargeTestSubscription(success)', fn () => $subscriptions->chargeTestSubscription(subscriptionId: $subscriptionId, simulateFailure: false));
$pause(20);
$failed = $step('chargeTestSubscription(failure)', fn () => $subscriptions->chargeTestSubscription(subscriptionId: $subscriptionId, simulateFailure: true));
$pause(20);

$invoiceList = $step('getSubscriptionInvoices', fn () => $subscriptions->getSubscriptionInvoices(subscriptionId: $subscriptionId));
$invoiceStatuses = [];
$failedInvoiceId = null;
foreach (($invoiceList?->data['items'] ?? []) as $invoice) {
    $invoiceStatuses[] = $invoice['status'] ?? null;
    if (($invoice['status'] ?? null) === 'FAILED' && $failedInvoiceId === null) {
        $failedInvoiceId = $invoice['id'] ?? null;
    }
}
if (is_string($failedInvoiceId)) {
    $step('retrySubscriptionInvoice', fn () => $invoices->retrySubscriptionInvoice(invoiceId: $failedInvoiceId));
    $pause(20);
}

$step('pauseSubscription', fn () => $subscriptions->pauseSubscription(subscriptionId: $subscriptionId));
$pause(5);
$step('resumeSubscription', fn () => $subscriptions->resumeSubscription(subscriptionId: $subscriptionId));
$pause(5);
$step('cancelSubscription', fn () => $subscriptions->cancelSubscription(subscriptionId: $subscriptionId));
$pause(5);
$step('revokeSubscriptionCustomerPaymentMethod', fn () => $customers->revokeSubscriptionCustomerPaymentMethod(customerId: $customerId, reason: 'probe cleanup'));
$step('archiveSubscriptionDiscount', fn () => $discounts->archiveSubscriptionDiscount(discountId: $discountId));
$step('archiveSubscriptionProduct', fn () => $products->archiveSubscriptionProduct(productId: $productId));
$step('deleteBillingKey', fn () => $billingKeys->deleteBillingKey($billingKey));

echo 'Waiting 60s for late webhooks...'.PHP_EOL;
$pause(60);

// Sanitize: keep the body shape, replace store-specific values.
$storeIdPlaceholder = 'store-00000000-0000-0000-0000-000000000000';
$captures = [];
foreach (file($captureFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
    $capture = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
    $body = json_decode($capture['body'], true);
    if (! is_array($body) || ! str_contains($capture['body'], $suffix)) {
        continue;
    }
    if (isset($body['data']['storeId'])) {
        $body['data']['storeId'] = $storeIdPlaceholder;
    }
    $captures[] = [
        'receivedAt' => $capture['receivedAt'],
        'verified' => $capture['verified'],
        'resultClassBeforeChange' => $capture['resultClass'] ?? null,
        'contentType' => $capture['headers']['content-type'],
        'signatureHeaderPresent' => is_string($capture['headers']['webhook-signature']),
        'body' => $body,
    ];
}

$types = array_values(array_unique(array_map(static fn (array $c): string => (string) ($c['body']['type'] ?? ''), $captures)));
sort($types);
$dataKeysByType = [];
foreach ($captures as $capture) {
    $keys = array_keys($capture['body']['data'] ?? []);
    sort($keys);
    $dataKeysByType[(string) $capture['body']['type']] = $keys;
}

$observation = [
    'observedAt' => gmdate('c'),
    'origin' => 'https://api.portone.io',
    'idSuffix' => $suffix,
    'steps' => $steps,
    'invoiceStatusesAfterCharges' => $invoiceStatuses,
    'receivedTypes' => $types,
    'dataKeysByType' => $dataKeysByType,
    'captures' => $captures,
];
file_put_contents(__DIR__.'/observation.json', json_encode($observation, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR).PHP_EOL);
echo json_encode(['receivedTypes' => $types, 'dataKeysByType' => $dataKeysByType], JSON_PRETTY_PRINT).PHP_EOL;
