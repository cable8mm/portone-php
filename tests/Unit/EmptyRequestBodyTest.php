<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Tests\Unit;

use Cable8mm\PortonePhp\Client\PortOneClient;
use Cable8mm\PortonePhp\Http\RequestExecutor;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

/**
 * T-072: an empty request body is sent as an empty JSON object.
 * The live API rejects `[]` with 400 INVALID_REQUEST and accepts `{}`
 * (.replworks/observations/2026-12-10-empty-request-body.md).
 */
final class EmptyRequestBodyTest extends TestCase
{
    public function test_list_operation_without_fields_sends_an_empty_object_as_request_body_query(): void
    {
        $history = [];
        $client = $this->client([
            new Response(200, [], '{"items":[],"page":{"number":0,"size":10,"totalCount":0}}'),
            new Response(200, [], '{"items":[],"page":{"number":0,"size":10,"totalCount":0}}'),
        ], $history);

        $client->subscription->getSubscriptions();
        $client->payment->getPayments();

        foreach ($history as $entry) {
            parse_str($entry['request']->getUri()->getQuery(), $query);
            self::assertSame('{}', $query['requestBody']);
        }
    }

    public function test_async_list_operation_without_fields_sends_an_empty_object(): void
    {
        $history = [];
        $client = $this->client([new Response(200, [], '{"items":[],"page":{"number":0,"size":10,"totalCount":0}}')], $history);

        $client->subscription->customer->getSubscriptionCustomersAsync()->wait();

        parse_str($history[0]['request']->getUri()->getQuery(), $query);
        self::assertSame('{}', $query['requestBody']);
    }

    public function test_json_body_operation_without_fields_sends_an_empty_object(): void
    {
        $history = [];
        $client = $this->client([new Response(200, [], '{"subscription":{"id":"s"},"invoice":{"id":"i"}}')], $history);

        $client->subscription->chargeTestSubscription('subscription-id');

        self::assertSame('{}', (string) $history[0]['request']->getBody());
        self::assertSame('application/json', $history[0]['request']->getHeaderLine('Content-Type'));
    }

    public function test_query_and_request_body_operation_without_body_fields_sends_an_empty_object(): void
    {
        $history = [];
        $client = $this->client([new Response(200, [], '{"subscription":{"id":"s"}}')], $history);

        $client->subscription->removeSubscriptionDiscount('subscription-id', 'discount-id', storeId: 'store-id');

        parse_str($history[0]['request']->getUri()->getQuery(), $query);
        self::assertSame(['storeId' => 'store-id', 'requestBody' => '{}'], $query);
    }

    public function test_request_bodies_with_fields_are_encoded_as_before(): void
    {
        $history = [];
        $client = $this->client([
            new Response(200, [], '{"items":[],"page":{"number":0,"size":10,"totalCount":0}}'),
            new Response(200, [], '{"subscription":{"id":"s"},"invoice":{"id":"i"}}'),
        ], $history);

        $client->subscription->getSubscriptions(page: ['number' => 0, 'size' => 10], metadata: []);
        $client->subscription->chargeTestSubscription('subscription-id', storeId: 'store-id');

        parse_str($history[0]['request']->getUri()->getQuery(), $query);
        self::assertSame('{"page":{"number":0,"size":10},"metadata":[]}', $query['requestBody']);
        self::assertSame('{"storeId":"store-id"}', (string) $history[1]['request']->getBody());
    }

    /**
     * @param  list<Response>  $responses
     * @param  array<int, array<string, mixed>>  $history
     */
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
