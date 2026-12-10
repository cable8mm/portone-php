<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Webhook;

/**
 * Subscription.* 이벤트에 포함되는 아이디 데이터를 나타냅니다.
 *
 * discountId는 Subscription.DiscountAdded, Subscription.DiscountRemoved 이벤트에만 있고, 그 밖에는 null입니다.
 */
final class WebhookSubscriptionData
{
    /**
     * WebhookSubscriptionData 객체를 초기화합니다.
     */
    public function __construct(
        public readonly string $subscriptionId,
        public readonly string $customerId,
        public readonly string $storeId,
        public readonly ?string $discountId = null,
    ) {}

    /**
     * 배열 형식의 웹훅 데이터로 WebhookSubscriptionData 객체를 생성합니다.
     *
     * @param  array<string,mixed>  $data
     * @return static 변환된 객체입니다.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['subscriptionId'] ?? ''),
            (string) ($data['customerId'] ?? ''),
            (string) ($data['storeId'] ?? ''),
            isset($data['discountId']) ? (string) $data['discountId'] : null,
        );
    }
}
