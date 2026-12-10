<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Webhook;

use DateTimeImmutable;

/**
 * Subscription.* 구독 이벤트의 검증된 웹훅을 타입이 지정된 객체로 나타냅니다.
 */
final class WebhookSubscription implements Webhook
{
    /** Known subscription event types per the PortOne V2 subscription webhook guide. */
    public const KNOWN_TYPES = [
        'Subscription.Created',
        'Subscription.Updated',
        'Subscription.Activated',
        'Subscription.Incomplete',
        'Subscription.Paused',
        'Subscription.Resumed',
        'Subscription.DiscountAdded',
        'Subscription.DiscountRemoved',
        'Subscription.Ended',
    ];

    /**
     * WebhookSubscription 객체를 초기화합니다.
     */
    public function __construct(
        public readonly string $type,
        public readonly DateTimeImmutable $timestamp,
        public readonly WebhookSubscriptionData $data,
    ) {}

    /**
     * 배열 형식의 웹훅 본문으로 WebhookSubscription 객체를 생성합니다.
     *
     * @param  array<string,mixed>  $body
     * @return static 변환된 객체입니다.
     */
    public static function fromArray(array $body): self
    {
        $type = $body['type'] ?? null;
        $timestamp = $body['timestamp'] ?? null;
        if (! is_string($type) || ! is_string($timestamp) || ! is_array($body['data'] ?? null)) {
            throw new \UnexpectedValueException('Invalid Subscription webhook body.');
        }

        return new self($type, new DateTimeImmutable($timestamp), WebhookSubscriptionData::fromArray($body['data']));
    }
}
