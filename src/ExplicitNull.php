<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp;

/**
 * 요청에 JSON null을 보내라는 표시입니다.
 *
 * PHP null을 넘긴 파라미터는 요청에서 빠집니다. PortOne이 null에 뜻을 주는 필드(예: updateSubscription의
 * endDate에 null을 보내면 무기한)는 이 값을 넘겨야 null이 전송됩니다.
 *
 *     $client->subscription->updateSubscription($subscriptionId, endDate: ExplicitNull::value());
 */
final class ExplicitNull
{
    private static ?self $instance = null;

    private function __construct() {}

    /**
     * JSON null로 보낼 값을 반환합니다.
     */
    public static function value(): self
    {
        return self::$instance ??= new self;
    }
}
