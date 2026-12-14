<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Tests\Unit;

use Cable8mm\PortonePhp\Client\PortOneClient;
use Cable8mm\PortonePhp\Exception\UnauthorizedException;
use Cable8mm\PortonePhp\ExplicitNull;
use Cable8mm\PortonePhp\Http\RequestExecutor;
use Cable8mm\PortonePhp\Model\ArchiveSubscriptionProductResponse;
use Cable8mm\PortonePhp\Model\CreateSubscriptionCustomerResponse;
use Cable8mm\PortonePhp\Model\DeleteSubscriptionInvoiceEmailTemplateResponse;
use Cable8mm\PortonePhp\Model\GetSubscriptionInvoiceStatsResponse;
use Cable8mm\PortonePhp\Model\GetSubscriptionResponse;
use Cable8mm\PortonePhp\Model\GetSubscriptionsResponse;
use Cable8mm\PortonePhp\Model\PreRegisterSubscriptionResponse;
use Cable8mm\PortonePhp\Model\RemoveSubscriptionDiscountResponse;
use Cable8mm\PortonePhp\Model\UpdateSubscriptionDiscountResponse;
use Cable8mm\PortonePhp\Model\UpdateSubscriptionResponse;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

/**
 * Request shapes and decoding of the subscription operations.
 * Response bodies follow the OpenAPI snapshot; the `items`/`page` list shape and the
 * 401 UNAUTHORIZED rejection follow .replworks/observations/2026-12-10-subscription-auth.md.
 */
final class SubscriptionOperationsTest extends TestCase
{
    public function test_list_operation_sends_fields_as_request_body_query_with_authentication(): void
    {
        $history = [];
        $client = $this->client([new Response(200, [], '{"items":[{"id":"subscription-id"}],"page":{"number":0,"size":10,"totalCount":1}}')], $history);

        $result = $client->subscription->getSubscriptions(page: ['number' => 0, 'size' => 10]);

        self::assertInstanceOf(GetSubscriptionsResponse::class, $result);
        self::assertSame('subscription-id', $result->items[0]['id']);
        self::assertSame(1, $result->page['totalCount']);
        $request = $history[0]['request'];
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/subscriptions', $request->getUri()->getPath());
        parse_str($request->getUri()->getQuery(), $query);
        self::assertSame(['page' => ['number' => 0, 'size' => 10]], json_decode($query['requestBody'], true));
        self::assertSame('PortOne test-secret', $request->getHeaderLine('Authorization'));
    }

    public function test_lookup_operation_puts_the_id_in_the_path_and_store_id_in_the_query(): void
    {
        $history = [];
        $client = $this->client([new Response(200, [], '{"subscription":{"id":"sub/1"}}')], $history);

        $result = $client->subscription->getSubscription('sub/1', 'store-id');

        self::assertInstanceOf(GetSubscriptionResponse::class, $result);
        self::assertSame(['id' => 'sub/1'], $result->subscription);
        self::assertSame('/subscriptions/sub%2F1', $history[0]['request']->getUri()->getPath());
        self::assertSame('storeId=store-id', $history[0]['request']->getUri()->getQuery());
    }

    public function test_create_and_update_operations_send_a_json_body(): void
    {
        $history = [];
        $client = $this->client([
            new Response(200, [], '{"customer":{"id":"customer-id"}}'),
            new Response(200, [], '{"discount":{"id":"discount-id"}}'),
        ], $history);

        $created = $client->subscription->customer->createSubscriptionCustomer(name: 'Hong', billingKey: 'billing-key');
        $updated = $client->subscription->discount->updateSubscriptionDiscount('discount-id', name: 'Spring');

        self::assertInstanceOf(CreateSubscriptionCustomerResponse::class, $created);
        self::assertNull($created->subscription);
        self::assertInstanceOf(UpdateSubscriptionDiscountResponse::class, $updated);
        self::assertSame('POST', $history[0]['request']->getMethod());
        self::assertSame(['name' => 'Hong', 'billingKey' => 'billing-key'], json_decode((string) $history[0]['request']->getBody(), true));
        self::assertSame('PATCH', $history[1]['request']->getMethod());
        self::assertSame('/discounts/discount-id', $history[1]['request']->getUri()->getPath());
        self::assertSame(['name' => 'Spring'], json_decode((string) $history[1]['request']->getBody(), true));
    }

    public function test_action_and_delete_operations_send_store_id_as_query(): void
    {
        $history = [];
        $client = $this->client([
            new Response(200, [], '{"product":{"id":"product-id"}}'),
            new Response(200, [], '{"invoiceEmailTemplateId":"template-id"}'),
        ], $history);

        $archived = $client->subscription->product->archiveSubscriptionProduct('product-id', 'store-id');
        $deleted = $client->subscription->invoiceEmailTemplate->deleteSubscriptionInvoiceEmailTemplate('template-id', 'store-id');

        self::assertInstanceOf(ArchiveSubscriptionProductResponse::class, $archived);
        self::assertInstanceOf(DeleteSubscriptionInvoiceEmailTemplateResponse::class, $deleted);
        self::assertSame('template-id', $deleted->invoiceEmailTemplateId);
        self::assertSame('POST', $history[0]['request']->getMethod());
        self::assertSame('/products/product-id/archive', $history[0]['request']->getUri()->getPath());
        self::assertSame('storeId=store-id', $history[0]['request']->getUri()->getQuery());
        self::assertSame('DELETE', $history[1]['request']->getMethod());
        self::assertSame('storeId=store-id', $history[1]['request']->getUri()->getQuery());
    }

    public function test_remove_discount_sends_store_id_and_request_body_as_query(): void
    {
        $history = [];
        $client = $this->client([new Response(200, [], '{"subscription":{"id":"subscription-id"}}')], $history);

        $result = $client->subscription->removeSubscriptionDiscount('subscription-id', 'discount-id', ['type' => 'SUBSCRIPTION'], 'store-id');

        self::assertInstanceOf(RemoveSubscriptionDiscountResponse::class, $result);
        $request = $history[0]['request'];
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame('/subscriptions/subscription-id/discounts/discount-id', $request->getUri()->getPath());
        parse_str($request->getUri()->getQuery(), $query);
        self::assertSame('store-id', $query['storeId']);
        self::assertSame(['appliesTo' => ['type' => 'SUBSCRIPTION']], json_decode($query['requestBody'], true));
    }

    public function test_string_fields_are_typed(): void
    {
        $client = $this->client([
            new Response(200, [], '{"subscription":{"id":"s"},"customer":{"id":"c"},"registrationSecret":"secret-value"}'),
            new Response(200, [], '{"statusCounts":[],"currencySummaries":[],"availableCurrencies":["KRW"]}'),
        ]);

        $preRegistered = $client->subscription->preRegisterSubscription();
        $stats = $client->subscription->invoice->getSubscriptionInvoiceStats();

        self::assertInstanceOf(PreRegisterSubscriptionResponse::class, $preRegistered);
        self::assertSame('secret-value', $preRegistered->registrationSecret);
        self::assertInstanceOf(GetSubscriptionInvoiceStatsResponse::class, $stats);
        self::assertSame(['KRW'], $stats->availableCurrencies);
    }

    public function test_async_counterpart_returns_the_same_result(): void
    {
        $body = '{"items":[],"page":{"number":0,"size":10,"totalCount":0}}';
        $client = $this->client([new Response(200, [], $body), new Response(200, [], $body)]);

        $sync = $client->subscription->customer->getSubscriptionCustomers();
        $async = $client->subscription->customer->getSubscriptionCustomersAsync()->wait();

        self::assertEquals($sync, $async);
    }

    public function test_unauthorized_response_raises_unauthorized_exception(): void
    {
        $client = $this->client([new Response(401, [], '{"type":"UNAUTHORIZED"}')]);

        $this->expectException(UnauthorizedException::class);
        $client->subscription->product->getSubscriptionProducts();
    }

    public function test_cash_receipt_customer_identity_number_type_is_sent(): void
    {
        $history = [];
        $client = $this->client([new Response(200, [], '{"payment":{"pgTxId":"tx","paidAt":"2026-12-10T00:00:00Z"}}')], $history);

        $client->payment->payWithBillingKey('payment-id', 'billing-key', cashReceipt: [
            'type' => 'PERSONAL',
            'customerIdentityNumber' => '01012345678',
            'customerIdentityNumberType' => 'PHONE',
        ]);

        $body = json_decode((string) $history[0]['request']->getBody(), true);
        self::assertSame('PHONE', $body['cashReceipt']['customerIdentityNumberType']);
    }

    /**
     * @param  list<Response>  $responses
     * @param  array<int, array<string, mixed>>  $history
     */
    public function test_explicit_null_sends_end_date_as_json_null_and_php_null_leaves_it_out(): void
    {
        // The response shape is UpdateSubscriptionResponse of the OpenAPI document: { subscription }.
        $history = [];
        $client = $this->client([
            new Response(200, [], '{"subscription":{"id":"subscription-id"}}'),
            new Response(200, [], '{"subscription":{"id":"subscription-id"}}'),
            new Response(200, [], '{"subscription":{"id":"subscription-id"}}'),
        ], $history);

        $updated = $client->subscription->updateSubscription('subscription-id', endDate: ExplicitNull::value());
        $client->subscription->updateSubscriptionAsync('subscription-id', endDate: ExplicitNull::value())->wait();
        $client->subscription->updateSubscription('subscription-id', endDate: null, sendInvoiceEmail: false);

        self::assertInstanceOf(UpdateSubscriptionResponse::class, $updated);
        self::assertSame('PATCH', $history[0]['request']->getMethod());
        self::assertSame('/subscriptions/subscription-id', $history[0]['request']->getUri()->getPath());
        self::assertSame('{"endDate":null}', (string) $history[0]['request']->getBody());
        self::assertSame('{"endDate":null}', (string) $history[1]['request']->getBody());
        self::assertSame('{"sendInvoiceEmail":false}', (string) $history[2]['request']->getBody());
        self::assertSame(ExplicitNull::value(), ExplicitNull::value());
    }

    public function test_invoice_email_template_creation_sends_the_observed_from_email(): void
    {
        // FR-044: the response shape is the one recorded live on 2026-12-14 ({ invoiceEmailTemplate }).
        $body = '{"invoiceEmailTemplate":{"id":"invoice-email-template-id","name":"T","senders":{"koKr":{"companyName":"T"}},"fromEmail":{"type":"PORTONE"},"events":["PAID"],"isActive":false}}';
        $history = [];
        $client = $this->client([new Response(200, [], $body), new Response(200, [], $body), new Response(200, [], $body)], $history);
        $senders = ['koKr' => ['companyName' => 'T']];

        $created = $client->subscription->invoiceEmailTemplate->createSubscriptionInvoiceEmailTemplate(name: 'T', senders: $senders, events: ['PAID'], fromEmail: ['type' => 'PORTONE']);
        $client->subscription->invoiceEmailTemplate->createSubscriptionInvoiceEmailTemplateAsync(name: 'T', senders: $senders, events: ['PAID'], fromEmail: ['type' => 'PORTONE'])->wait();
        $client->subscription->invoiceEmailTemplate->createSubscriptionInvoiceEmailTemplate(name: 'T', senders: $senders, events: ['PAID']);

        self::assertSame(['type' => 'PORTONE'], $created->data['invoiceEmailTemplate']['fromEmail']);
        self::assertSame(['POST', '/invoice-email-templates'], [$history[0]['request']->getMethod(), $history[0]['request']->getUri()->getPath()]);
        self::assertSame('{"name":"T","senders":{"koKr":{"companyName":"T"}},"events":["PAID"],"fromEmail":{"type":"PORTONE"}}', (string) $history[0]['request']->getBody());
        self::assertSame((string) $history[0]['request']->getBody(), (string) $history[1]['request']->getBody());
        self::assertSame('{"name":"T","senders":{"koKr":{"companyName":"T"}},"events":["PAID"]}', (string) $history[2]['request']->getBody());
    }

    private function client(array $responses, array &$history = []): PortOneClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($history));
        $httpClient = new Client(['handler' => $stack, 'http_errors' => false]);
        $executor = new class('test-secret', $httpClient) extends RequestExecutor
        {
            public function __construct(string $apiSecret, private readonly Client $testClient)
            {
                parent::__construct($apiSecret);
            }

            protected function createClient(): Client
            {
                return $this->testClient;
            }
        };

        return new PortOneClient('test-secret', $executor);
    }
}
