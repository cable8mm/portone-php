<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Model;

/**
 * PortOne V2 API의 구독 인보이스 집계 조회 성공 응답을 나타내는 모델입니다.
 */
final class GetSubscriptionInvoiceStatsResponse extends OperationResponse
{
    /**
     * GetSubscriptionInvoiceStatsResponse 객체를 초기화합니다.
     *
     * @param  list<array<string,mixed>>  $statusCounts
     * @param  list<array<string,mixed>>  $currencySummaries
     * @param  list<string>  $availableCurrencies
     * @param  array<string,mixed>  $data  디코딩된 응답 본문입니다.
     */
    public function __construct(public readonly array $statusCounts, public readonly array $currencySummaries, public readonly array $availableCurrencies, array $data = [])
    {
        parent::__construct($data);
    }

    /**
     * 배열 형식의 API 응답 데이터로 GetSubscriptionInvoiceStatsResponse 객체를 생성합니다.
     *
     * @param  array<string,mixed>  $data
     * @return static 변환된 객체입니다.
     */
    public static function fromArray(array $data): static
    {
        return new self(statusCounts: self::requireObjectList($data, 'statusCounts', self::class), currencySummaries: self::requireObjectList($data, 'currencySummaries', self::class), availableCurrencies: self::requireStringList($data, 'availableCurrencies', self::class), data: $data);
    }
}
