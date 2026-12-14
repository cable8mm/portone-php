<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Client;

use Cable8mm\PortonePhp\Async\Future;
use Cable8mm\PortonePhp\ExplicitNull;
use Cable8mm\PortonePhp\Http\RequestExecutor;
use Cable8mm\PortonePhp\Model;

/**
 * 구독 API 작업과 구독 하위 클라이언트에 접근할 수 있습니다.
 */
final class SubscriptionClient extends AbstractClient
{
    public readonly SubscriptionCustomerClient $customer;

    public readonly SubscriptionProductClient $product;

    public readonly SubscriptionDiscountClient $discount;

    public readonly SubscriptionInvoiceClient $invoice;

    public readonly SubscriptionInvoiceEmailTemplateClient $invoiceEmailTemplate;

    /**
     * SubscriptionClient 객체를 초기화합니다.
     *
     * @param  string  $apiSecret  PortOne V2 API 요청 인증에 사용하는 API Secret입니다.
     * @param  RequestExecutor|null  $executor  부모 클라이언트와 공유하는 요청 실행기입니다.
     */
    public function __construct(#[\SensitiveParameter] string $apiSecret, ?RequestExecutor $executor = null)
    {
        parent::__construct($apiSecret, $executor);
        $this->customer = new SubscriptionCustomerClient('', $this->executor);
        $this->product = new SubscriptionProductClient('', $this->executor);
        $this->discount = new SubscriptionDiscountClient('', $this->executor);
        $this->invoice = new SubscriptionInvoiceClient('', $this->executor);
        $this->invoiceEmailTemplate = new SubscriptionInvoiceEmailTemplateClient('', $this->executor);
    }

    /**
     * 구독에 할인 추가 기능입니다.
     * 구독에 할인을 붙입니다. 다음 결제부터 적용되며 결제 직전까지 추가할 수 있습니다. 개수 제한은 없고 같은 할인을 중복해서 붙일 수는 없습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $discountId  붙일 할인 아이디
     * @param  array<string, mixed>|null  $appliesTo  적용 범위: 같은 할인을 상품 범위로 여러 번 붙일 수 있으나 상품이 겹치면 안 되고, 구독 전체 범위는 하나만 둘 수 있습니다.
     * @param  array<string, mixed>|null  $duration  지속 방식
     */
    public function addSubscriptionDiscount(?string $subscriptionId = null, ?string $storeId = null, ?string $discountId = null, ?array $appliesTo = null, ?array $duration = null): Model\AddSubscriptionDiscountResponse
    {
        return $this->callOperation('addSubscriptionDiscount', 'POST', '/subscriptions/{subscriptionId}/discounts', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId, 'discountId' => $discountId, 'appliesTo' => $appliesTo, 'duration' => $duration], Model\AddSubscriptionDiscountResponse::class, true);
    }

    /**
     * 구독에 할인 추가 기능입니다.
     * 구독에 할인을 붙입니다. 다음 결제부터 적용되며 결제 직전까지 추가할 수 있습니다. 개수 제한은 없고 같은 할인을 중복해서 붙일 수는 없습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $discountId  붙일 할인 아이디
     * @param  array<string, mixed>|null  $appliesTo  적용 범위: 같은 할인을 상품 범위로 여러 번 붙일 수 있으나 상품이 겹치면 안 되고, 구독 전체 범위는 하나만 둘 수 있습니다.
     * @param  array<string, mixed>|null  $duration  지속 방식
     */
    public function addSubscriptionDiscountAsync(?string $subscriptionId = null, ?string $storeId = null, ?string $discountId = null, ?array $appliesTo = null, ?array $duration = null): Future
    {
        return $this->callOperationAsync('addSubscriptionDiscount', 'POST', '/subscriptions/{subscriptionId}/discounts', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId, 'discountId' => $discountId, 'appliesTo' => $appliesTo, 'duration' => $duration], Model\AddSubscriptionDiscountResponse::class, true);
    }

    /**
     * 구독 해지 기능입니다.
     * 구독을 해지합니다. 해지한 구독은 다시 살릴 수 없습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function cancelSubscription(?string $subscriptionId = null, ?string $storeId = null): Model\CancelSubscriptionResponse
    {
        return $this->callOperation('cancelSubscription', 'POST', '/subscriptions/{subscriptionId}/cancel', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\CancelSubscriptionResponse::class, false);
    }

    /**
     * 구독 해지 기능입니다.
     * 구독을 해지합니다. 해지한 구독은 다시 살릴 수 없습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function cancelSubscriptionAsync(?string $subscriptionId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('cancelSubscription', 'POST', '/subscriptions/{subscriptionId}/cancel', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\CancelSubscriptionResponse::class, false);
    }

    /**
     * 테스트 구독 즉시 청구 기능입니다.
     * 테스트 고객의 구독을 지금 한 회차 청구합니다. 다음 청구 예정 회차를 앞당겨 청구하며, 결제 실패를 시험하려면 실패 시뮬레이션을 켭니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  bool|null  $simulateFailure  실패 시뮬레이션 여부: true면 결제사에 요청하지 않고 결제 실패로 처리합니다. 실패 웹훅과 미완료 상태를 시험할 때 씁니다.
     */
    public function chargeTestSubscription(?string $subscriptionId = null, ?string $storeId = null, ?bool $simulateFailure = null): Model\ChargeTestSubscriptionResponse
    {
        return $this->callOperation('chargeTestSubscription', 'POST', '/subscriptions/{subscriptionId}/charge-test', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId, 'simulateFailure' => $simulateFailure], Model\ChargeTestSubscriptionResponse::class, true);
    }

    /**
     * 테스트 구독 즉시 청구 기능입니다.
     * 테스트 고객의 구독을 지금 한 회차 청구합니다. 다음 청구 예정 회차를 앞당겨 청구하며, 결제 실패를 시험하려면 실패 시뮬레이션을 켭니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  bool|null  $simulateFailure  실패 시뮬레이션 여부: true면 결제사에 요청하지 않고 결제 실패로 처리합니다. 실패 웹훅과 미완료 상태를 시험할 때 씁니다.
     */
    public function chargeTestSubscriptionAsync(?string $subscriptionId = null, ?string $storeId = null, ?bool $simulateFailure = null): Future
    {
        return $this->callOperationAsync('chargeTestSubscription', 'POST', '/subscriptions/{subscriptionId}/charge-test', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId, 'simulateFailure' => $simulateFailure], Model\ChargeTestSubscriptionResponse::class, true);
    }

    /**
     * 구독 생성 기능입니다.
     * 이미 등록된 고객에게 구독을 추가합니다. 청구 시작일이 오늘이면 첫 인보이스를 즉시 결제합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  구독 아이디: 미입력 시 자동 생성됩니다.
     * @param  string|null  $customerId  고객 아이디
     * @param  array<string, mixed>|null  $items  구독 항목: 정기 과금 상품이 하나 이상 있어야 합니다.
     * @param  array<string, mixed>|null  $discounts  붙일 할인: 할인마다 적용 범위와 지속 방식을 정합니다.
     * @param  string|null  $billStartDate  청구 시작일: 미입력 시 오늘입니다. 지난 날짜는 입력할 수 없습니다.
     * @param  string|null  $endDate  구독 종료일: 구독이 끝나는 날로, 청구 시작일보다 뒤여야 합니다. 이날과 그 뒤로는 청구하지 않습니다. 미입력 시 무기한입니다.
     * @param  bool|null  $sendInvoiceEmail  인보이스 메일 발송 여부: 미입력 시 고객 이메일이 있으면 발송합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터
     * @param  array<string, mixed>|null  $paymentOptions  결제 옵션: 매 회차 결제 요청에 그대로 실립니다. 미입력 시 모두 비어 있습니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     */
    public function createSubscription(?string $storeId = null, ?string $id = null, ?string $customerId = null, ?array $items = null, ?array $discounts = null, ?string $billStartDate = null, ?string $endDate = null, ?bool $sendInvoiceEmail = null, ?array $metadata = null, ?array $paymentOptions = null, ?string $memo = null): Model\CreateSubscriptionResponse
    {
        return $this->callOperation('createSubscription', 'POST', '/subscriptions', ['storeId' => $storeId, 'id' => $id, 'customerId' => $customerId, 'items' => $items, 'discounts' => $discounts, 'billStartDate' => $billStartDate, 'endDate' => $endDate, 'sendInvoiceEmail' => $sendInvoiceEmail, 'metadata' => $metadata, 'paymentOptions' => $paymentOptions, 'memo' => $memo], Model\CreateSubscriptionResponse::class, true);
    }

    /**
     * 구독 생성 기능입니다.
     * 이미 등록된 고객에게 구독을 추가합니다. 청구 시작일이 오늘이면 첫 인보이스를 즉시 결제합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  구독 아이디: 미입력 시 자동 생성됩니다.
     * @param  string|null  $customerId  고객 아이디
     * @param  array<string, mixed>|null  $items  구독 항목: 정기 과금 상품이 하나 이상 있어야 합니다.
     * @param  array<string, mixed>|null  $discounts  붙일 할인: 할인마다 적용 범위와 지속 방식을 정합니다.
     * @param  string|null  $billStartDate  청구 시작일: 미입력 시 오늘입니다. 지난 날짜는 입력할 수 없습니다.
     * @param  string|null  $endDate  구독 종료일: 구독이 끝나는 날로, 청구 시작일보다 뒤여야 합니다. 이날과 그 뒤로는 청구하지 않습니다. 미입력 시 무기한입니다.
     * @param  bool|null  $sendInvoiceEmail  인보이스 메일 발송 여부: 미입력 시 고객 이메일이 있으면 발송합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터
     * @param  array<string, mixed>|null  $paymentOptions  결제 옵션: 매 회차 결제 요청에 그대로 실립니다. 미입력 시 모두 비어 있습니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     */
    public function createSubscriptionAsync(?string $storeId = null, ?string $id = null, ?string $customerId = null, ?array $items = null, ?array $discounts = null, ?string $billStartDate = null, ?string $endDate = null, ?bool $sendInvoiceEmail = null, ?array $metadata = null, ?array $paymentOptions = null, ?string $memo = null): Future
    {
        return $this->callOperationAsync('createSubscription', 'POST', '/subscriptions', ['storeId' => $storeId, 'id' => $id, 'customerId' => $customerId, 'items' => $items, 'discounts' => $discounts, 'billStartDate' => $billStartDate, 'endDate' => $endDate, 'sendInvoiceEmail' => $sendInvoiceEmail, 'metadata' => $metadata, 'paymentOptions' => $paymentOptions, 'memo' => $memo], Model\CreateSubscriptionResponse::class, true);
    }

    /**
     * 구독 조회 기능입니다.
     * 주어진 아이디로 구독을 조회합니다. 붙어 있는 할인과 다음 청구 예정 시각이 함께 내려갑니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscription(?string $subscriptionId = null, ?string $storeId = null): Model\GetSubscriptionResponse
    {
        return $this->callOperation('getSubscription', 'GET', '/subscriptions/{subscriptionId}', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\GetSubscriptionResponse::class, false);
    }

    /**
     * 구독 조회 기능입니다.
     * 주어진 아이디로 구독을 조회합니다. 붙어 있는 할인과 다음 청구 예정 시각이 함께 내려갑니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionAsync(?string $subscriptionId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('getSubscription', 'GET', '/subscriptions/{subscriptionId}', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\GetSubscriptionResponse::class, false);
    }

    /**
     * 구독에 붙은 할인 조회 기능입니다.
     * 구독에 붙어 있는 할인을 남은 회차와 상태와 함께 조회합니다. 제거된 할인은 빠집니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionDiscountUsages(?string $subscriptionId = null, ?string $storeId = null): Model\GetSubscriptionDiscountUsagesResponse
    {
        return $this->callOperation('getSubscriptionDiscountUsages', 'GET', '/subscriptions/{subscriptionId}/discounts', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\GetSubscriptionDiscountUsagesResponse::class, false);
    }

    /**
     * 구독에 붙은 할인 조회 기능입니다.
     * 구독에 붙어 있는 할인을 남은 회차와 상태와 함께 조회합니다. 제거된 할인은 빠집니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionDiscountUsagesAsync(?string $subscriptionId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('getSubscriptionDiscountUsages', 'GET', '/subscriptions/{subscriptionId}/discounts', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\GetSubscriptionDiscountUsagesResponse::class, false);
    }

    /**
     * 구독의 인보이스 다건 조회 기능입니다.
     * 한 구독의 인보이스를 청구 일시 역순으로 조회합니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  string|null  $from  조회 시작 일시: 청구 일시 기준입니다. 미입력 시 90일 전입니다.
     * @param  string|null  $to  조회 종료 일시: 청구 일시 기준입니다. 미입력 시 현재입니다.
     */
    public function getSubscriptionInvoices(?string $subscriptionId = null, ?string $storeId = null, ?array $page = null, ?string $from = null, ?string $to = null): Model\GetSubscriptionInvoicesResponse
    {
        return $this->callOperation('getSubscriptionInvoices', 'GET', '/subscriptions/{subscriptionId}/invoices', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId, 'page' => $page, 'from' => $from, 'to' => $to], Model\GetSubscriptionInvoicesResponse::class, true);
    }

    /**
     * 구독의 인보이스 다건 조회 기능입니다.
     * 한 구독의 인보이스를 청구 일시 역순으로 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  string|null  $from  조회 시작 일시: 청구 일시 기준입니다. 미입력 시 90일 전입니다.
     * @param  string|null  $to  조회 종료 일시: 청구 일시 기준입니다. 미입력 시 현재입니다.
     */
    public function getSubscriptionInvoicesAsync(?string $subscriptionId = null, ?string $storeId = null, ?array $page = null, ?string $from = null, ?string $to = null): Future
    {
        return $this->callOperationAsync('getSubscriptionInvoices', 'GET', '/subscriptions/{subscriptionId}/invoices', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId, 'page' => $page, 'from' => $from, 'to' => $to], Model\GetSubscriptionInvoicesResponse::class, true);
    }

    /**
     * 구독 다건 조회 기능입니다.
     * 조건에 맞는 구독 리스트를 조회합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  string|null  $status  구독 상태
     * @param  string|null  $customerId  고객 아이디
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 key-value가 모두 일치하는 구독만 조회합니다.
     */
    public function getSubscriptions(?string $storeId = null, ?array $page = null, ?string $status = null, ?string $customerId = null, ?array $metadata = null): Model\GetSubscriptionsResponse
    {
        return $this->callOperation('getSubscriptions', 'GET', '/subscriptions', ['storeId' => $storeId, 'page' => $page, 'status' => $status, 'customerId' => $customerId, 'metadata' => $metadata], Model\GetSubscriptionsResponse::class, true);
    }

    /**
     * 구독 다건 조회 기능입니다.
     * 조건에 맞는 구독 리스트를 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  string|null  $status  구독 상태
     * @param  string|null  $customerId  고객 아이디
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 key-value가 모두 일치하는 구독만 조회합니다.
     */
    public function getSubscriptionsAsync(?string $storeId = null, ?array $page = null, ?string $status = null, ?string $customerId = null, ?array $metadata = null): Future
    {
        return $this->callOperationAsync('getSubscriptions', 'GET', '/subscriptions', ['storeId' => $storeId, 'page' => $page, 'status' => $status, 'customerId' => $customerId, 'metadata' => $metadata], Model\GetSubscriptionsResponse::class, true);
    }

    /**
     * 구독 일시중지 기능입니다.
     * 구독을 일시중지합니다. 중지 중에는 인보이스 생성과 결제가 없습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function pauseSubscription(?string $subscriptionId = null, ?string $storeId = null): Model\PauseSubscriptionResponse
    {
        return $this->callOperation('pauseSubscription', 'POST', '/subscriptions/{subscriptionId}/pause', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\PauseSubscriptionResponse::class, false);
    }

    /**
     * 구독 일시중지 기능입니다.
     * 구독을 일시중지합니다. 중지 중에는 인보이스 생성과 결제가 없습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function pauseSubscriptionAsync(?string $subscriptionId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('pauseSubscription', 'POST', '/subscriptions/{subscriptionId}/pause', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\PauseSubscriptionResponse::class, false);
    }

    /**
     * 구독 사전 등록 기능입니다.
     * 결제수단 없이 구독을 미리 만듭니다. 구독 등록 SDK로 결제수단이 등록되면 그 시점에 구독이 시작되고 첫 회차를 결제합니다. 그 전까지 구독은 INCOMPLETE 상태이며 시작일이 없습니다. 고객이 없으면 함께 만들고, 있으면 입력한 필드만 갱신합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  구독 아이디: 미입력 시 자동 생성됩니다.
     * @param  array<string, mixed>|null  $customer  구독 고객: 함께 등록할 구독 고객 정보
     * @param  array<string, mixed>|null  $items  구독 항목: 정기 과금 상품이 하나 이상 있어야 합니다.
     * @param  array<string, mixed>|null  $discounts  붙일 할인: 할인마다 적용 범위와 지속 방식을 정합니다.
     * @param  string|null  $endDate  구독 종료일: 구독이 끝나는 날로, 오늘보다 뒤여야 합니다. 이날이 되면 구독 등록을 할 수 없습니다. 미입력 시 무기한입니다.
     * @param  bool|null  $sendInvoiceEmail  인보이스 메일 발송 여부: 미입력 시 고객 이메일이 있으면 발송합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터
     * @param  array<string, mixed>|null  $paymentOptions  결제 옵션: 매 회차 결제 요청에 그대로 실립니다. 미입력 시 모두 비어 있습니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     */
    public function preRegisterSubscription(?string $storeId = null, ?string $id = null, ?array $customer = null, ?array $items = null, ?array $discounts = null, ?string $endDate = null, ?bool $sendInvoiceEmail = null, ?array $metadata = null, ?array $paymentOptions = null, ?string $memo = null): Model\PreRegisterSubscriptionResponse
    {
        return $this->callOperation('preRegisterSubscription', 'POST', '/subscriptions/pre-register', ['storeId' => $storeId, 'id' => $id, 'customer' => $customer, 'items' => $items, 'discounts' => $discounts, 'endDate' => $endDate, 'sendInvoiceEmail' => $sendInvoiceEmail, 'metadata' => $metadata, 'paymentOptions' => $paymentOptions, 'memo' => $memo], Model\PreRegisterSubscriptionResponse::class, true);
    }

    /**
     * 구독 사전 등록 기능입니다.
     * 결제수단 없이 구독을 미리 만듭니다. 구독 등록 SDK로 결제수단이 등록되면 그 시점에 구독이 시작되고 첫 회차를 결제합니다. 그 전까지 구독은 INCOMPLETE 상태이며 시작일이 없습니다. 고객이 없으면 함께 만들고, 있으면 입력한 필드만 갱신합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  구독 아이디: 미입력 시 자동 생성됩니다.
     * @param  array<string, mixed>|null  $customer  구독 고객: 함께 등록할 구독 고객 정보
     * @param  array<string, mixed>|null  $items  구독 항목: 정기 과금 상품이 하나 이상 있어야 합니다.
     * @param  array<string, mixed>|null  $discounts  붙일 할인: 할인마다 적용 범위와 지속 방식을 정합니다.
     * @param  string|null  $endDate  구독 종료일: 구독이 끝나는 날로, 오늘보다 뒤여야 합니다. 이날이 되면 구독 등록을 할 수 없습니다. 미입력 시 무기한입니다.
     * @param  bool|null  $sendInvoiceEmail  인보이스 메일 발송 여부: 미입력 시 고객 이메일이 있으면 발송합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터
     * @param  array<string, mixed>|null  $paymentOptions  결제 옵션: 매 회차 결제 요청에 그대로 실립니다. 미입력 시 모두 비어 있습니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     */
    public function preRegisterSubscriptionAsync(?string $storeId = null, ?string $id = null, ?array $customer = null, ?array $items = null, ?array $discounts = null, ?string $endDate = null, ?bool $sendInvoiceEmail = null, ?array $metadata = null, ?array $paymentOptions = null, ?string $memo = null): Future
    {
        return $this->callOperationAsync('preRegisterSubscription', 'POST', '/subscriptions/pre-register', ['storeId' => $storeId, 'id' => $id, 'customer' => $customer, 'items' => $items, 'discounts' => $discounts, 'endDate' => $endDate, 'sendInvoiceEmail' => $sendInvoiceEmail, 'metadata' => $metadata, 'paymentOptions' => $paymentOptions, 'memo' => $memo], Model\PreRegisterSubscriptionResponse::class, true);
    }

    /**
     * 다음 인보이스 미리보기 기능입니다.
     * 구독의 다음 회차가 어떻게 청구될지 미리 계산해 보여줍니다. 실제 인보이스를 만들지는 않습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function previewSubscriptionInvoice(?string $subscriptionId = null, ?string $storeId = null): Model\PreviewSubscriptionInvoiceResponse
    {
        return $this->callOperation('previewSubscriptionInvoice', 'GET', '/subscriptions/{subscriptionId}/invoice-preview', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\PreviewSubscriptionInvoiceResponse::class, false);
    }

    /**
     * 다음 인보이스 미리보기 기능입니다.
     * 구독의 다음 회차가 어떻게 청구될지 미리 계산해 보여줍니다. 실제 인보이스를 만들지는 않습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function previewSubscriptionInvoiceAsync(?string $subscriptionId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('previewSubscriptionInvoice', 'GET', '/subscriptions/{subscriptionId}/invoice-preview', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\PreviewSubscriptionInvoiceResponse::class, false);
    }

    /**
     * 구독에서 할인 제거 기능입니다.
     * 구독에서 할인을 제거합니다. 적용 범위를 지정하면 그 범위로 붙은 것만, 지정하지 않으면 그 할인이 붙은 모든 범위를 제거합니다. 다음 결제부터 그 할인이 적용되지 않습니다. 붙어 있지 않으면 아무 일도 하지 않습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $discountId  제거할 할인 아이디
     * @param  array<string, mixed>|null  $appliesTo  제거할 적용 범위: 미입력 시 그 할인이 붙은 모든 범위를 제거합니다.
     * @param  string|null  $storeId  상점 아이디
     */
    public function removeSubscriptionDiscount(?string $subscriptionId = null, ?string $discountId = null, ?array $appliesTo = null, ?string $storeId = null): Model\RemoveSubscriptionDiscountResponse
    {
        return $this->callOperationWithQueryRequestBody('removeSubscriptionDiscount', 'DELETE', '/subscriptions/{subscriptionId}/discounts/{discountId}', ['subscriptionId' => $subscriptionId, 'discountId' => $discountId, 'storeId' => $storeId], ['appliesTo' => $appliesTo], Model\RemoveSubscriptionDiscountResponse::class);
    }

    /**
     * 구독에서 할인 제거 기능입니다.
     * 구독에서 할인을 제거합니다. 적용 범위를 지정하면 그 범위로 붙은 것만, 지정하지 않으면 그 할인이 붙은 모든 범위를 제거합니다. 다음 결제부터 그 할인이 적용되지 않습니다. 붙어 있지 않으면 아무 일도 하지 않습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $discountId  제거할 할인 아이디
     * @param  array<string, mixed>|null  $appliesTo  제거할 적용 범위: 미입력 시 그 할인이 붙은 모든 범위를 제거합니다.
     * @param  string|null  $storeId  상점 아이디
     */
    public function removeSubscriptionDiscountAsync(?string $subscriptionId = null, ?string $discountId = null, ?array $appliesTo = null, ?string $storeId = null): Future
    {
        return $this->callOperationWithQueryRequestBodyAsync('removeSubscriptionDiscount', 'DELETE', '/subscriptions/{subscriptionId}/discounts/{discountId}', ['subscriptionId' => $subscriptionId, 'discountId' => $discountId, 'storeId' => $storeId], ['appliesTo' => $appliesTo], Model\RemoveSubscriptionDiscountResponse::class);
    }

    /**
     * 구독 재개 기능입니다.
     * 일시중지한 구독을 재개합니다. 청구 기준일과 기준 시각을 유지하므로 원래 정기결제일에 다음 인보이스를 만듭니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function resumeSubscription(?string $subscriptionId = null, ?string $storeId = null): Model\ResumeSubscriptionResponse
    {
        return $this->callOperation('resumeSubscription', 'POST', '/subscriptions/{subscriptionId}/resume', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\ResumeSubscriptionResponse::class, false);
    }

    /**
     * 구독 재개 기능입니다.
     * 일시중지한 구독을 재개합니다. 청구 기준일과 기준 시각을 유지하므로 원래 정기결제일에 다음 인보이스를 만듭니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function resumeSubscriptionAsync(?string $subscriptionId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('resumeSubscription', 'POST', '/subscriptions/{subscriptionId}/resume', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId], Model\ResumeSubscriptionResponse::class, false);
    }

    /**
     * 구독 수정 기능입니다.
     * 구독을 수정합니다. 입력하지 않은 필드는 기존 값을 유지하며, 변경은 다음 결제부터 반영됩니다. 일할 계산은 하지 않습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $items  구독 항목: 전체 교체입니다. 추가·삭제·수량 변경을 한 번에 보냅니다. 정기 과금 상품이 하나 이상 있어야 하고, 담긴 정기 상품들의 청구 주기가 같아야 합니다. 시작한 구독은 청구 주기가 다른 정기 상품으로 바꿀 수 없고, 사전 등록 상태(구독 등록 전)에서는 새 상품의 청구 주기를 따릅니다.
     * @param  string|ExplicitNull|null  $endDate  구독 종료일: 구독이 끝나는 날로, 오늘보다 뒤여야 합니다. 이날과 그 뒤로는 청구하지 않습니다. null을 보내면 무기한이 됩니다. null을 보내려면 ExplicitNull::value()를 넘깁니다(PHP null은 보내지 않습니다).
     * @param  bool|null  $sendInvoiceEmail  인보이스 메일 발송 여부
     * @param  string|null  $nextBillingDate  다음 청구일: 정기결제일을 옮깁니다. 오늘보다 뒤이고 종료일보다 앞이어야 하며, 지정한 날짜가 새 청구 기준일이 됩니다. 기준 시각과 회차 번호는 유지됩니다. 사전 등록한 구독은 구독 등록 전에 지정할 수 없습니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 값으로 전체를 교체합니다.
     * @param  array<string, mixed>|null  $paymentOptions  결제 옵션: 입력한 필드만 고치고, null을 보낸 필드는 지웁니다. 다음 결제와 실패한 인보이스의 재시도부터 반영됩니다. 고객에게 등록된 결제수단이 있으면 고친 값으로 결제할 수 있는지 미리 확인하고, 결제할 수 없으면 수정하지 않습니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     */
    public function updateSubscription(?string $subscriptionId = null, ?string $storeId = null, ?array $items = null, string|ExplicitNull|null $endDate = null, ?bool $sendInvoiceEmail = null, ?string $nextBillingDate = null, ?array $metadata = null, ?array $paymentOptions = null, ?string $memo = null): Model\UpdateSubscriptionResponse
    {
        return $this->callOperation('updateSubscription', 'PATCH', '/subscriptions/{subscriptionId}', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId, 'items' => $items, 'endDate' => $endDate, 'sendInvoiceEmail' => $sendInvoiceEmail, 'nextBillingDate' => $nextBillingDate, 'metadata' => $metadata, 'paymentOptions' => $paymentOptions, 'memo' => $memo], Model\UpdateSubscriptionResponse::class, true);
    }

    /**
     * 구독 수정 기능입니다.
     * 구독을 수정합니다. 입력하지 않은 필드는 기존 값을 유지하며, 변경은 다음 결제부터 반영됩니다. 일할 계산은 하지 않습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $items  구독 항목: 전체 교체입니다. 추가·삭제·수량 변경을 한 번에 보냅니다. 정기 과금 상품이 하나 이상 있어야 하고, 담긴 정기 상품들의 청구 주기가 같아야 합니다. 시작한 구독은 청구 주기가 다른 정기 상품으로 바꿀 수 없고, 사전 등록 상태(구독 등록 전)에서는 새 상품의 청구 주기를 따릅니다.
     * @param  string|ExplicitNull|null  $endDate  구독 종료일: 구독이 끝나는 날로, 오늘보다 뒤여야 합니다. 이날과 그 뒤로는 청구하지 않습니다. null을 보내면 무기한이 됩니다. null을 보내려면 ExplicitNull::value()를 넘깁니다(PHP null은 보내지 않습니다).
     * @param  bool|null  $sendInvoiceEmail  인보이스 메일 발송 여부
     * @param  string|null  $nextBillingDate  다음 청구일: 정기결제일을 옮깁니다. 오늘보다 뒤이고 종료일보다 앞이어야 하며, 지정한 날짜가 새 청구 기준일이 됩니다. 기준 시각과 회차 번호는 유지됩니다. 사전 등록한 구독은 구독 등록 전에 지정할 수 없습니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 값으로 전체를 교체합니다.
     * @param  array<string, mixed>|null  $paymentOptions  결제 옵션: 입력한 필드만 고치고, null을 보낸 필드는 지웁니다. 다음 결제와 실패한 인보이스의 재시도부터 반영됩니다. 고객에게 등록된 결제수단이 있으면 고친 값으로 결제할 수 있는지 미리 확인하고, 결제할 수 없으면 수정하지 않습니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     */
    public function updateSubscriptionAsync(?string $subscriptionId = null, ?string $storeId = null, ?array $items = null, string|ExplicitNull|null $endDate = null, ?bool $sendInvoiceEmail = null, ?string $nextBillingDate = null, ?array $metadata = null, ?array $paymentOptions = null, ?string $memo = null): Future
    {
        return $this->callOperationAsync('updateSubscription', 'PATCH', '/subscriptions/{subscriptionId}', ['subscriptionId' => $subscriptionId, 'storeId' => $storeId, 'items' => $items, 'endDate' => $endDate, 'sendInvoiceEmail' => $sendInvoiceEmail, 'nextBillingDate' => $nextBillingDate, 'metadata' => $metadata, 'paymentOptions' => $paymentOptions, 'memo' => $memo], Model\UpdateSubscriptionResponse::class, true);
    }
}
