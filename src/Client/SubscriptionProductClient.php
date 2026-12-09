<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Client;

use Cable8mm\PortonePhp\Async\Future;
use Cable8mm\PortonePhp\Model;

/**
 * 구독 상품 API 작업을 제공합니다.
 */
final class SubscriptionProductClient extends AbstractClient
{
    /**
     * 구독 상품 보관 기능입니다.
     * 구독 상품을 보관합니다. 보관된 상품은 새 구독에 담을 수 없고, 기존 구독의 청구는 유지됩니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function archiveSubscriptionProduct(?string $productId = null, ?string $storeId = null): Model\ArchiveSubscriptionProductResponse
    {
        return $this->callOperation('archiveSubscriptionProduct', 'POST', '/products/{productId}/archive', ['productId' => $productId, 'storeId' => $storeId], Model\ArchiveSubscriptionProductResponse::class, false);
    }

    /**
     * 구독 상품 보관 기능입니다.
     * 구독 상품을 보관합니다. 보관된 상품은 새 구독에 담을 수 없고, 기존 구독의 청구는 유지됩니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function archiveSubscriptionProductAsync(?string $productId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('archiveSubscriptionProduct', 'POST', '/products/{productId}/archive', ['productId' => $productId, 'storeId' => $storeId], Model\ArchiveSubscriptionProductResponse::class, false);
    }

    /**
     * 구독 상품 생성 기능입니다.
     * 구독 결제에 사용할 상품을 생성합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  상품 아이디: 미입력 시 자동 생성됩니다.
     * @param  string|null  $name  상품명
     * @param  string|null  $description  상품 설명
     * @param  string|null  $pricingType  과금 유형: 구독 상품 과금 유형
     * @param  array<string, mixed>|null  $interval  청구 주기: 정기 과금 상품에만 입력합니다.
     * @param  int|null  $amount  상품 가격
     * @param  string|null  $currency  통화: KRW, USD, JPY만 지원합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터
     */
    public function createSubscriptionProduct(?string $storeId = null, ?string $id = null, ?string $name = null, ?string $description = null, ?string $pricingType = null, ?array $interval = null, ?int $amount = null, ?string $currency = null, ?array $metadata = null): Model\CreateSubscriptionProductResponse
    {
        return $this->callOperation('createSubscriptionProduct', 'POST', '/products', ['storeId' => $storeId, 'id' => $id, 'name' => $name, 'description' => $description, 'pricingType' => $pricingType, 'interval' => $interval, 'amount' => $amount, 'currency' => $currency, 'metadata' => $metadata], Model\CreateSubscriptionProductResponse::class, true);
    }

    /**
     * 구독 상품 생성 기능입니다.
     * 구독 결제에 사용할 상품을 생성합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  상품 아이디: 미입력 시 자동 생성됩니다.
     * @param  string|null  $name  상품명
     * @param  string|null  $description  상품 설명
     * @param  string|null  $pricingType  과금 유형: 구독 상품 과금 유형
     * @param  array<string, mixed>|null  $interval  청구 주기: 정기 과금 상품에만 입력합니다.
     * @param  int|null  $amount  상품 가격
     * @param  string|null  $currency  통화: KRW, USD, JPY만 지원합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터
     */
    public function createSubscriptionProductAsync(?string $storeId = null, ?string $id = null, ?string $name = null, ?string $description = null, ?string $pricingType = null, ?array $interval = null, ?int $amount = null, ?string $currency = null, ?array $metadata = null): Future
    {
        return $this->callOperationAsync('createSubscriptionProduct', 'POST', '/products', ['storeId' => $storeId, 'id' => $id, 'name' => $name, 'description' => $description, 'pricingType' => $pricingType, 'interval' => $interval, 'amount' => $amount, 'currency' => $currency, 'metadata' => $metadata], Model\CreateSubscriptionProductResponse::class, true);
    }

    /**
     * 구독 상품 조회 기능입니다.
     * 주어진 아이디로 구독 상품을 조회합니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionProduct(?string $productId = null, ?string $storeId = null): Model\GetSubscriptionProductResponse
    {
        return $this->callOperation('getSubscriptionProduct', 'GET', '/products/{productId}', ['productId' => $productId, 'storeId' => $storeId], Model\GetSubscriptionProductResponse::class, false);
    }

    /**
     * 구독 상품 조회 기능입니다.
     * 주어진 아이디로 구독 상품을 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionProductAsync(?string $productId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('getSubscriptionProduct', 'GET', '/products/{productId}', ['productId' => $productId, 'storeId' => $storeId], Model\GetSubscriptionProductResponse::class, false);
    }

    /**
     * 구독 상품 다건 조회 기능입니다.
     * 조건에 맞는 구독 상품 리스트를 조회합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  bool|null  $archived  보관한 상품 포함 여부: 미입력이거나 true면 보관한 상품도 포함해 조회하고, false면 보관하지 않은 상품만 조회합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 key-value가 모두 일치하는 상품만 조회합니다.
     */
    public function getSubscriptionProducts(?string $storeId = null, ?array $page = null, ?bool $archived = null, ?array $metadata = null): Model\GetSubscriptionProductsResponse
    {
        return $this->callOperation('getSubscriptionProducts', 'GET', '/products', ['storeId' => $storeId, 'page' => $page, 'archived' => $archived, 'metadata' => $metadata], Model\GetSubscriptionProductsResponse::class, true);
    }

    /**
     * 구독 상품 다건 조회 기능입니다.
     * 조건에 맞는 구독 상품 리스트를 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  bool|null  $archived  보관한 상품 포함 여부: 미입력이거나 true면 보관한 상품도 포함해 조회하고, false면 보관하지 않은 상품만 조회합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 key-value가 모두 일치하는 상품만 조회합니다.
     */
    public function getSubscriptionProductsAsync(?string $storeId = null, ?array $page = null, ?bool $archived = null, ?array $metadata = null): Future
    {
        return $this->callOperationAsync('getSubscriptionProducts', 'GET', '/products', ['storeId' => $storeId, 'page' => $page, 'archived' => $archived, 'metadata' => $metadata], Model\GetSubscriptionProductsResponse::class, true);
    }

    /**
     * 구독 상품 청구 중지 기능입니다.
     * 구독 상품의 청구를 중지합니다. 이 상품이 담긴 구독은 해당 회차를 청구하지 않습니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function pauseSubscriptionProductBilling(?string $productId = null, ?string $storeId = null): Model\PauseSubscriptionProductBillingResponse
    {
        return $this->callOperation('pauseSubscriptionProductBilling', 'POST', '/products/{productId}/pause-billing', ['productId' => $productId, 'storeId' => $storeId], Model\PauseSubscriptionProductBillingResponse::class, false);
    }

    /**
     * 구독 상품 청구 중지 기능입니다.
     * 구독 상품의 청구를 중지합니다. 이 상품이 담긴 구독은 해당 회차를 청구하지 않습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function pauseSubscriptionProductBillingAsync(?string $productId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('pauseSubscriptionProductBilling', 'POST', '/products/{productId}/pause-billing', ['productId' => $productId, 'storeId' => $storeId], Model\PauseSubscriptionProductBillingResponse::class, false);
    }

    /**
     * 구독 상품 청구 재개 기능입니다.
     * 중지된 구독 상품의 청구를 다시 시작합니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function resumeSubscriptionProductBilling(?string $productId = null, ?string $storeId = null): Model\ResumeSubscriptionProductBillingResponse
    {
        return $this->callOperation('resumeSubscriptionProductBilling', 'POST', '/products/{productId}/resume-billing', ['productId' => $productId, 'storeId' => $storeId], Model\ResumeSubscriptionProductBillingResponse::class, false);
    }

    /**
     * 구독 상품 청구 재개 기능입니다.
     * 중지된 구독 상품의 청구를 다시 시작합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function resumeSubscriptionProductBillingAsync(?string $productId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('resumeSubscriptionProductBilling', 'POST', '/products/{productId}/resume-billing', ['productId' => $productId, 'storeId' => $storeId], Model\ResumeSubscriptionProductBillingResponse::class, false);
    }

    /**
     * 구독 상품 수정 기능입니다.
     * 구독 상품을 수정합니다. 입력하지 않은 필드는 기존 값을 유지하며, 보관된 상품은 수정할 수 없습니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  상품명
     * @param  string|null  $description  상품 설명
     * @param  int|null  $amount  상품 가격
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 값으로 전체를 교체합니다.
     */
    public function updateSubscriptionProduct(?string $productId = null, ?string $storeId = null, ?string $name = null, ?string $description = null, ?int $amount = null, ?array $metadata = null): Model\UpdateSubscriptionProductResponse
    {
        return $this->callOperation('updateSubscriptionProduct', 'PATCH', '/products/{productId}', ['productId' => $productId, 'storeId' => $storeId, 'name' => $name, 'description' => $description, 'amount' => $amount, 'metadata' => $metadata], Model\UpdateSubscriptionProductResponse::class, true);
    }

    /**
     * 구독 상품 수정 기능입니다.
     * 구독 상품을 수정합니다. 입력하지 않은 필드는 기존 값을 유지하며, 보관된 상품은 수정할 수 없습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $productId  구독 상품 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  상품명
     * @param  string|null  $description  상품 설명
     * @param  int|null  $amount  상품 가격
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 값으로 전체를 교체합니다.
     */
    public function updateSubscriptionProductAsync(?string $productId = null, ?string $storeId = null, ?string $name = null, ?string $description = null, ?int $amount = null, ?array $metadata = null): Future
    {
        return $this->callOperationAsync('updateSubscriptionProduct', 'PATCH', '/products/{productId}', ['productId' => $productId, 'storeId' => $storeId, 'name' => $name, 'description' => $description, 'amount' => $amount, 'metadata' => $metadata], Model\UpdateSubscriptionProductResponse::class, true);
    }
}
