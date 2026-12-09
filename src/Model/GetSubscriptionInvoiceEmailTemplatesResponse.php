<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Model;

/**
 * PortOne V2 API의 인보이스 메일 템플릿 다건 조회 성공 응답을 나타내는 모델입니다.
 */
final class GetSubscriptionInvoiceEmailTemplatesResponse extends OperationResponse
{
    /**
     * GetSubscriptionInvoiceEmailTemplatesResponse 객체를 초기화합니다.
     *
     * @param  list<array<string,mixed>>  $items
     * @param  array<string,mixed>  $data  디코딩된 응답 본문입니다.
     */
    public function __construct(public readonly array $items, public readonly array $page, array $data = [])
    {
        parent::__construct($data);
    }

    /**
     * 배열 형식의 API 응답 데이터로 GetSubscriptionInvoiceEmailTemplatesResponse 객체를 생성합니다.
     *
     * @param  array<string,mixed>  $data
     * @return static 변환된 객체입니다.
     */
    public static function fromArray(array $data): static
    {
        return new self(items: self::requireObjectList($data, 'items', self::class), page: self::requireObject($data, 'page', self::class), data: $data);
    }
}
