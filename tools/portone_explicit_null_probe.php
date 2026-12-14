<?php

declare(strict_types=1);

// T-075 live E2E: updateSubscription with endDate ExplicitNull::value() clears the
// endDate that a test-store subscription had (FR-042, AC-035). Everything created
// here is cleaned up at the end.

use Cable8mm\PortonePhp\Client\BillingKeyClient;
use Cable8mm\PortonePhp\Client\SubscriptionClient;
use Cable8mm\PortonePhp\Client\SubscriptionCustomerClient;
use Cable8mm\PortonePhp\Client\SubscriptionProductClient;
use Cable8mm\PortonePhp\ExplicitNull;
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

function check(bool $condition, string $message): void
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
    echo 'ok: '.$message.PHP_EOL;
}

$apiSecret = env('PORTONE_API_SECRET');
$suffix = bin2hex(random_bytes(4));
$customerId = 'portone-php-e2e-customer-'.$suffix;
$productId = 'portone-php-e2e-product-'.$suffix;
$subscriptionId = 'portone-php-e2e-subscription-'.$suffix;
$billingKeys = new BillingKeyClient($apiSecret);
$customers = new SubscriptionCustomerClient($apiSecret);
$subscriptions = new SubscriptionClient($apiSecret);
$products = new SubscriptionProductClient($apiSecret);
$billingKey = null;
$exitCode = 0;

try {
    $billingKey = $billingKeys->issueBillingKey(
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
        'portone-php-explicit-null-e2e',
        null,
        null,
        true,
    )->billingKeyInfo->billingKey;
    $customers->createSubscriptionCustomer(id: $customerId, name: 'portone-php e2e', billingKey: $billingKey);
    $products->createSubscriptionProduct(id: $productId, name: 'portone-php e2e product', pricingType: 'RECURRING', interval: ['unit' => 'MONTH', 'count' => 1], amount: 1000, currency: 'KRW');
    $subscriptions->createSubscription(id: $subscriptionId, customerId: $customerId, items: [['productId' => $productId, 'quantity' => 1]], sendInvoiceEmail: false);

    $tomorrow = (new DateTimeImmutable('tomorrow', new DateTimeZone('Asia/Seoul')))->format('Y-m-d');
    $subscriptions->updateSubscription(subscriptionId: $subscriptionId, endDate: $tomorrow);
    $ending = $subscriptions->getSubscription(subscriptionId: $subscriptionId)->subscription;
    check(($ending['endDate'] ?? null) === $tomorrow, 'endDate is set to tomorrow before the call');

    $subscriptions->updateSubscription(subscriptionId: $subscriptionId, endDate: ExplicitNull::value());
    $cleared = $subscriptions->getSubscription(subscriptionId: $subscriptionId)->subscription;
    check(! isset($cleared['endDate']), 'endDate is cleared after updateSubscription with ExplicitNull');
    check(($cleared['status'] ?? null) === 'ACTIVE', 'the subscription stays ACTIVE');
    check(isset($cleared['nextBillingAt']), 'nextBillingAt is present again (observed value: '.($cleared['nextBillingAt'] ?? 'none').')');
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class.': '.$exception->getMessage().PHP_EOL);
    $exitCode = 1;
} finally {
    foreach ([
        static fn () => $subscriptions->cancelSubscription(subscriptionId: $subscriptionId),
        static fn () => $customers->revokeSubscriptionCustomerPaymentMethod(customerId: $customerId, reason: 'portone-php e2e cleanup'),
        static fn () => $products->archiveSubscriptionProduct(productId: $productId),
        static fn () => $billingKey === null ? null : $billingKeys->deleteBillingKey(billingKey: $billingKey, reason: 'portone-php e2e cleanup'),
    ] as $cleanUp) {
        try {
            $cleanUp();
        } catch (Throwable) {
            // Nothing else to undo for a step that cannot run.
        }
    }
}

exit($exitCode);
