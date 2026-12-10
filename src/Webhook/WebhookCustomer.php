<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Webhook;

use DateTimeImmutable;

/**
 * Customer.* 구독 이벤트의 검증된 웹훅을 타입이 지정된 객체로 나타냅니다.
 */
final class WebhookCustomer implements Webhook
{
    /** Known customer event types per the PortOne V2 subscription webhook guide. */
    public const KNOWN_TYPES = [
        'Customer.Created',
        'Customer.Updated',
        'Customer.PaymentMethodRegistered',
        'Customer.PaymentMethodRevoked',
    ];

    /**
     * WebhookCustomer 객체를 초기화합니다.
     */
    public function __construct(
        public readonly string $type,
        public readonly DateTimeImmutable $timestamp,
        public readonly WebhookCustomerData $data,
    ) {}

    /**
     * 배열 형식의 웹훅 본문으로 WebhookCustomer 객체를 생성합니다.
     *
     * @param  array<string,mixed>  $body
     * @return static 변환된 객체입니다.
     */
    public static function fromArray(array $body): self
    {
        $type = $body['type'] ?? null;
        $timestamp = $body['timestamp'] ?? null;
        if (! is_string($type) || ! is_string($timestamp) || ! is_array($body['data'] ?? null)) {
            throw new \UnexpectedValueException('Invalid Customer webhook body.');
        }

        return new self($type, new DateTimeImmutable($timestamp), WebhookCustomerData::fromArray($body['data']));
    }
}
