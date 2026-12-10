<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Webhook;

/**
 * Customer.* 이벤트에 포함되는 아이디 데이터를 나타냅니다.
 */
final class WebhookCustomerData
{
    /**
     * WebhookCustomerData 객체를 초기화합니다.
     */
    public function __construct(
        public readonly string $customerId,
        public readonly string $storeId,
    ) {}

    /**
     * 배열 형식의 웹훅 데이터로 WebhookCustomerData 객체를 생성합니다.
     *
     * @param  array<string,mixed>  $data
     * @return static 변환된 객체입니다.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['customerId'] ?? ''),
            (string) ($data['storeId'] ?? ''),
        );
    }
}
