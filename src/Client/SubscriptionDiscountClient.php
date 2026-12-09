<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Client;

use Cable8mm\PortonePhp\Async\Future;
use Cable8mm\PortonePhp\Model;

/**
 * 구독 할인 API 작업을 제공합니다.
 */
final class SubscriptionDiscountClient extends AbstractClient
{
    /**
     * 구독 할인 보관 기능입니다.
     * 구독 할인을 보관합니다. 보관된 할인은 새로 붙일 수 없고, 이미 붙은 구독에서는 잔여 회차까지 적용됩니다.
     *
     * @param  string|null  $discountId  구독 할인 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function archiveSubscriptionDiscount(?string $discountId = null, ?string $storeId = null): Model\ArchiveSubscriptionDiscountResponse
    {
        return $this->callOperation('archiveSubscriptionDiscount', 'POST', '/discounts/{discountId}/archive', ['discountId' => $discountId, 'storeId' => $storeId], Model\ArchiveSubscriptionDiscountResponse::class, false);
    }

    /**
     * 구독 할인 보관 기능입니다.
     * 구독 할인을 보관합니다. 보관된 할인은 새로 붙일 수 없고, 이미 붙은 구독에서는 잔여 회차까지 적용됩니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $discountId  구독 할인 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function archiveSubscriptionDiscountAsync(?string $discountId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('archiveSubscriptionDiscount', 'POST', '/discounts/{discountId}/archive', ['discountId' => $discountId, 'storeId' => $storeId], Model\ArchiveSubscriptionDiscountResponse::class, false);
    }

    /**
     * 구독 할인 생성 기능입니다.
     * 구독에 붙여 인보이스 금액을 깎는 할인을 생성합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  할인 아이디: 미입력 시 자동 생성됩니다.
     * @param  string|null  $name  할인명
     * @param  string|null  $type  할인 유형: 구독 할인 유형
     * @param  int|null  $value  할인 값: 정률은 1~100, 정액은 금액입니다.
     * @param  string|null  $currency  통화: 정액 할인에만 입력합니다. KRW, USD, JPY만 지원합니다.
     * @param  string|null  $redeemBy  적용 마감일: 날짜를 나타내는 문자열로, `yyyy-MM-dd` 형식을 따릅니다.
     */
    public function createSubscriptionDiscount(?string $storeId = null, ?string $id = null, ?string $name = null, ?string $type = null, ?int $value = null, ?string $currency = null, ?string $redeemBy = null): Model\CreateSubscriptionDiscountResponse
    {
        return $this->callOperation('createSubscriptionDiscount', 'POST', '/discounts', ['storeId' => $storeId, 'id' => $id, 'name' => $name, 'type' => $type, 'value' => $value, 'currency' => $currency, 'redeemBy' => $redeemBy], Model\CreateSubscriptionDiscountResponse::class, true);
    }

    /**
     * 구독 할인 생성 기능입니다.
     * 구독에 붙여 인보이스 금액을 깎는 할인을 생성합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  할인 아이디: 미입력 시 자동 생성됩니다.
     * @param  string|null  $name  할인명
     * @param  string|null  $type  할인 유형: 구독 할인 유형
     * @param  int|null  $value  할인 값: 정률은 1~100, 정액은 금액입니다.
     * @param  string|null  $currency  통화: 정액 할인에만 입력합니다. KRW, USD, JPY만 지원합니다.
     * @param  string|null  $redeemBy  적용 마감일: 날짜를 나타내는 문자열로, `yyyy-MM-dd` 형식을 따릅니다.
     */
    public function createSubscriptionDiscountAsync(?string $storeId = null, ?string $id = null, ?string $name = null, ?string $type = null, ?int $value = null, ?string $currency = null, ?string $redeemBy = null): Future
    {
        return $this->callOperationAsync('createSubscriptionDiscount', 'POST', '/discounts', ['storeId' => $storeId, 'id' => $id, 'name' => $name, 'type' => $type, 'value' => $value, 'currency' => $currency, 'redeemBy' => $redeemBy], Model\CreateSubscriptionDiscountResponse::class, true);
    }

    /**
     * 구독 할인 조회 기능입니다.
     * 주어진 아이디로 구독 할인을 조회합니다. 보관된 할인도 조회됩니다.
     *
     * @param  string|null  $discountId  구독 할인 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionDiscount(?string $discountId = null, ?string $storeId = null): Model\GetSubscriptionDiscountResponse
    {
        return $this->callOperation('getSubscriptionDiscount', 'GET', '/discounts/{discountId}', ['discountId' => $discountId, 'storeId' => $storeId], Model\GetSubscriptionDiscountResponse::class, false);
    }

    /**
     * 구독 할인 조회 기능입니다.
     * 주어진 아이디로 구독 할인을 조회합니다. 보관된 할인도 조회됩니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $discountId  구독 할인 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionDiscountAsync(?string $discountId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('getSubscriptionDiscount', 'GET', '/discounts/{discountId}', ['discountId' => $discountId, 'storeId' => $storeId], Model\GetSubscriptionDiscountResponse::class, false);
    }

    /**
     * 구독 할인 다건 조회 기능입니다.
     * 조건에 맞는 구독 할인 리스트를 조회합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  bool|null  $archived  보관한 할인 포함 여부: 미입력이거나 true면 보관한 할인도 포함해 조회하고, false면 보관하지 않은 할인만 조회합니다.
     */
    public function getSubscriptionDiscounts(?string $storeId = null, ?array $page = null, ?bool $archived = null): Model\GetSubscriptionDiscountsResponse
    {
        return $this->callOperation('getSubscriptionDiscounts', 'GET', '/discounts', ['storeId' => $storeId, 'page' => $page, 'archived' => $archived], Model\GetSubscriptionDiscountsResponse::class, true);
    }

    /**
     * 구독 할인 다건 조회 기능입니다.
     * 조건에 맞는 구독 할인 리스트를 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  bool|null  $archived  보관한 할인 포함 여부: 미입력이거나 true면 보관한 할인도 포함해 조회하고, false면 보관하지 않은 할인만 조회합니다.
     */
    public function getSubscriptionDiscountsAsync(?string $storeId = null, ?array $page = null, ?bool $archived = null): Future
    {
        return $this->callOperationAsync('getSubscriptionDiscounts', 'GET', '/discounts', ['storeId' => $storeId, 'page' => $page, 'archived' => $archived], Model\GetSubscriptionDiscountsResponse::class, true);
    }

    /**
     * 구독 할인 보관 해제 기능입니다.
     * 보관된 구독 할인의 보관을 해제해 다시 구독에 붙일 수 있게 합니다.
     *
     * @param  string|null  $discountId  구독 할인 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function unarchiveSubscriptionDiscount(?string $discountId = null, ?string $storeId = null): Model\UnarchiveSubscriptionDiscountResponse
    {
        return $this->callOperation('unarchiveSubscriptionDiscount', 'POST', '/discounts/{discountId}/unarchive', ['discountId' => $discountId, 'storeId' => $storeId], Model\UnarchiveSubscriptionDiscountResponse::class, false);
    }

    /**
     * 구독 할인 보관 해제 기능입니다.
     * 보관된 구독 할인의 보관을 해제해 다시 구독에 붙일 수 있게 합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $discountId  구독 할인 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function unarchiveSubscriptionDiscountAsync(?string $discountId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('unarchiveSubscriptionDiscount', 'POST', '/discounts/{discountId}/unarchive', ['discountId' => $discountId, 'storeId' => $storeId], Model\UnarchiveSubscriptionDiscountResponse::class, false);
    }

    /**
     * 구독 할인 수정 기능입니다.
     * 구독 할인의 이름을 수정합니다. 적용 마감일이 지난 할인도 이름은 바꿀 수 있습니다. 할인 조건과 적용 마감일은 생성 후 바꿀 수 없으므로 바꾸려면 새 할인을 만들어야 합니다.
     *
     * @param  string|null  $discountId  구독 할인 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  할인명
     */
    public function updateSubscriptionDiscount(?string $discountId = null, ?string $storeId = null, ?string $name = null): Model\UpdateSubscriptionDiscountResponse
    {
        return $this->callOperation('updateSubscriptionDiscount', 'PATCH', '/discounts/{discountId}', ['discountId' => $discountId, 'storeId' => $storeId, 'name' => $name], Model\UpdateSubscriptionDiscountResponse::class, true);
    }

    /**
     * 구독 할인 수정 기능입니다.
     * 구독 할인의 이름을 수정합니다. 적용 마감일이 지난 할인도 이름은 바꿀 수 있습니다. 할인 조건과 적용 마감일은 생성 후 바꿀 수 없으므로 바꾸려면 새 할인을 만들어야 합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $discountId  구독 할인 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  할인명
     */
    public function updateSubscriptionDiscountAsync(?string $discountId = null, ?string $storeId = null, ?string $name = null): Future
    {
        return $this->callOperationAsync('updateSubscriptionDiscount', 'PATCH', '/discounts/{discountId}', ['discountId' => $discountId, 'storeId' => $storeId, 'name' => $name], Model\UpdateSubscriptionDiscountResponse::class, true);
    }
}
