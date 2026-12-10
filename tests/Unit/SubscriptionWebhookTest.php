<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Tests\Unit;

use Cable8mm\PortonePhp\Exception\WebhookVerificationException;
use Cable8mm\PortonePhp\Webhook\UnrecognizedWebhook;
use Cable8mm\PortonePhp\Webhook\Webhook;
use Cable8mm\PortonePhp\Webhook\WebhookBillingKey;
use Cable8mm\PortonePhp\Webhook\WebhookCustomer;
use Cable8mm\PortonePhp\Webhook\WebhookInvoice;
use Cable8mm\PortonePhp\Webhook\WebhookSigner;
use Cable8mm\PortonePhp\Webhook\WebhookSubscription;
use Cable8mm\PortonePhp\Webhook\WebhookTransaction;
use Cable8mm\PortonePhp\Webhook\WebhookVerifier;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * T-074 — Typed subscription webhooks.
 *
 * Every body comes from the live observation of T-073
 * (tests/fixtures/subscription-webhook-payloads-sanitized.json).
 */
final class SubscriptionWebhookTest extends TestCase
{
    private const SECRET = 'c2VjcmV0';   // base64("secret")

    /** @return array<string, array{string, array<string,mixed>}> */
    public static function recordedBodyProvider(): array
    {
        $fixture = json_decode(
            (string) file_get_contents(__DIR__.'/../fixtures/subscription-webhook-payloads-sanitized.json'),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        $cases = [];
        foreach ($fixture['bodies'] as $index => $body) {
            $cases[$index.' '.$body['type']] = [
                json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
                $body,
            ];
        }

        return $cases;
    }

    /** @param array<string,mixed> $body */
    #[DataProvider('recordedBodyProvider')]
    public function test_recorded_body_returns_the_typed_webhook_of_its_family(string $raw, array $body): void
    {
        $result = $this->verify($raw);
        $data = $body['data'];

        self::assertSame($body['type'], $result->type);
        self::assertEquals(new \DateTimeImmutable($body['timestamp']), $result->timestamp);
        self::assertSame($data['storeId'], $result->data->storeId);
        self::assertSame($data['customerId'], $result->data->customerId);

        if (str_starts_with($body['type'], 'Customer.')) {
            self::assertInstanceOf(WebhookCustomer::class, $result);
        } elseif (str_starts_with($body['type'], 'Subscription.')) {
            self::assertInstanceOf(WebhookSubscription::class, $result);
            self::assertSame($data['subscriptionId'], $result->data->subscriptionId);
            self::assertSame($data['discountId'] ?? null, $result->data->discountId);
        } elseif (str_starts_with($body['type'], 'Invoice.')) {
            self::assertInstanceOf(WebhookInvoice::class, $result);
            self::assertSame($data['invoiceId'], $result->data->invoiceId);
            self::assertSame($data['subscriptionId'], $result->data->subscriptionId);
        } else {
            self::fail('Unexpected recorded type '.$body['type']);
        }
    }

    public function test_recorded_bodies_cover_all_three_families_and_the_failed_invoice(): void
    {
        $types = array_map(static fn (array $case): string => $case[1]['type'], self::recordedBodyProvider());

        self::assertContains('Customer.Created', $types);
        self::assertContains('Subscription.Activated', $types);
        self::assertContains('Invoice.Paid', $types);
        self::assertContains('Invoice.PaymentFailed', $types);
    }

    public function test_discount_id_is_null_on_a_subscription_event_without_it(): void
    {
        $body = $this->recordedBody('Subscription.Activated');

        $result = $this->verify(json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));

        self::assertInstanceOf(WebhookSubscription::class, $result);
        self::assertArrayNotHasKey('discountId', $body['data']);
        self::assertNull($result->data->discountId);
    }

    public function test_known_types_match_the_documented_types(): void
    {
        self::assertSame(
            ['Customer.Created', 'Customer.Updated', 'Customer.PaymentMethodRegistered', 'Customer.PaymentMethodRevoked'],
            WebhookCustomer::KNOWN_TYPES,
        );
        self::assertSame(
            ['Subscription.Created', 'Subscription.Updated', 'Subscription.Activated', 'Subscription.Incomplete', 'Subscription.Paused', 'Subscription.Resumed', 'Subscription.DiscountAdded', 'Subscription.DiscountRemoved', 'Subscription.Ended'],
            WebhookSubscription::KNOWN_TYPES,
        );
        self::assertSame(
            ['Invoice.Paid', 'Invoice.PaymentFailed', 'Invoice.Canceled', 'Invoice.Regenerated', 'Invoice.PaymentRefunded'],
            WebhookInvoice::KNOWN_TYPES,
        );
    }

    public function test_type_outside_the_known_families_still_returns_unrecognized_webhook(): void
    {
        $body = $this->recordedBody('Invoice.Paid');
        $body['type'] = 'Checkout.Completed';
        $raw = json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        $result = $this->verify($raw);

        self::assertInstanceOf(UnrecognizedWebhook::class, $result);
    }

    public function test_transaction_and_billing_key_results_are_unchanged(): void
    {
        $transaction = $this->verify('{"type":"Transaction.Paid","timestamp":"2026-10-12T15:00:00Z","data":{"paymentId":"p","storeId":"s","transactionId":"t"}}');
        $billingKey = $this->verify('{"type":"BillingKey.Issued","timestamp":"2026-10-12T15:00:00Z","data":{"billingKey":"b","storeId":"s"}}');

        self::assertInstanceOf(WebhookTransaction::class, $transaction);
        self::assertInstanceOf(WebhookBillingKey::class, $billingKey);
    }

    public function test_subscription_family_body_without_data_is_rejected(): void
    {
        $this->expectException(WebhookVerificationException::class);

        $this->verify('{"type":"Invoice.Paid","timestamp":"2026-12-10T05:21:12.601964Z"}');
    }

    public function test_changed_body_of_a_recorded_webhook_is_rejected(): void
    {
        $raw = json_encode($this->recordedBody('Invoice.PaymentFailed'), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        $headers = (new WebhookSigner(self::SECRET))->headers($raw);

        $this->expectException(WebhookVerificationException::class);

        (new WebhookVerifier(self::SECRET))->verify(
            str_replace('Invoice.PaymentFailed', 'Invoice.Paid', $raw),
            $headers['webhook-id'],
            $headers['webhook-signature'],
            $headers['webhook-timestamp'],
        );
    }

    private function verify(string $raw): Webhook
    {
        $headers = (new WebhookSigner(self::SECRET))->headers($raw);

        return (new WebhookVerifier(self::SECRET))->verify(
            $raw,
            $headers['webhook-id'],
            $headers['webhook-signature'],
            $headers['webhook-timestamp'],
        );
    }

    /** @return array<string,mixed> */
    private function recordedBody(string $type): array
    {
        foreach (self::recordedBodyProvider() as [, $body]) {
            if ($body['type'] === $type) {
                return $body;
            }
        }

        self::fail('No recorded body for '.$type);
    }
}
