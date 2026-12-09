<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Client;

use Cable8mm\PortonePhp\Async\Future;
use Cable8mm\PortonePhp\Model;

/**
 * 구독 고객 API 작업을 제공합니다.
 */
final class SubscriptionCustomerClient extends AbstractClient
{
    /**
     * 구독 고객 등록 기능입니다.
     * 빌링키와 함께 구독 고객을 등록합니다. 이미 있는 고객이면 입력한 필드만 갱신합니다. 이미 빌링키가 있는 고객이면 새 빌링키로 교체하며, 이전 빌링키는 해지하지 않습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  고객 아이디: 미입력 시 새 고객으로 등록하고 아이디를 자동 생성합니다. 입력한 아이디의 고객이 있으면 그 고객을 갱신합니다.
     * @param  string|null  $name  고객명: 신규 고객이면 필수입니다.
     * @param  string|null  $email  이메일
     * @param  string|null  $phoneNumber  휴대폰 번호
     * @param  string|null  $businessRegistrationNumber  사업자등록번호
     * @param  string|null  $billingKey  등록할 빌링키: 해당 상점의 카드 빌링키여야 합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 값으로 전체를 교체합니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     * @param  array<string, mixed>|null  $subscription  함께 만들 구독: 입력하면 고객 등록과 구독 생성을 한 번에 처리합니다. 구독 생성이 실패하면 고객도 만들지 않습니다.
     */
    public function createSubscriptionCustomer(?string $storeId = null, ?string $id = null, ?string $name = null, ?string $email = null, ?string $phoneNumber = null, ?string $businessRegistrationNumber = null, ?string $billingKey = null, ?array $metadata = null, ?string $memo = null, ?array $subscription = null): Model\CreateSubscriptionCustomerResponse
    {
        return $this->callOperation('createSubscriptionCustomer', 'POST', '/customers', ['storeId' => $storeId, 'id' => $id, 'name' => $name, 'email' => $email, 'phoneNumber' => $phoneNumber, 'businessRegistrationNumber' => $businessRegistrationNumber, 'billingKey' => $billingKey, 'metadata' => $metadata, 'memo' => $memo, 'subscription' => $subscription], Model\CreateSubscriptionCustomerResponse::class, true);
    }

    /**
     * 구독 고객 등록 기능입니다.
     * 빌링키와 함께 구독 고객을 등록합니다. 이미 있는 고객이면 입력한 필드만 갱신합니다. 이미 빌링키가 있는 고객이면 새 빌링키로 교체하며, 이전 빌링키는 해지하지 않습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $id  고객 아이디: 미입력 시 새 고객으로 등록하고 아이디를 자동 생성합니다. 입력한 아이디의 고객이 있으면 그 고객을 갱신합니다.
     * @param  string|null  $name  고객명: 신규 고객이면 필수입니다.
     * @param  string|null  $email  이메일
     * @param  string|null  $phoneNumber  휴대폰 번호
     * @param  string|null  $businessRegistrationNumber  사업자등록번호
     * @param  string|null  $billingKey  등록할 빌링키: 해당 상점의 카드 빌링키여야 합니다.
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 값으로 전체를 교체합니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     * @param  array<string, mixed>|null  $subscription  함께 만들 구독: 입력하면 고객 등록과 구독 생성을 한 번에 처리합니다. 구독 생성이 실패하면 고객도 만들지 않습니다.
     */
    public function createSubscriptionCustomerAsync(?string $storeId = null, ?string $id = null, ?string $name = null, ?string $email = null, ?string $phoneNumber = null, ?string $businessRegistrationNumber = null, ?string $billingKey = null, ?array $metadata = null, ?string $memo = null, ?array $subscription = null): Future
    {
        return $this->callOperationAsync('createSubscriptionCustomer', 'POST', '/customers', ['storeId' => $storeId, 'id' => $id, 'name' => $name, 'email' => $email, 'phoneNumber' => $phoneNumber, 'businessRegistrationNumber' => $businessRegistrationNumber, 'billingKey' => $billingKey, 'metadata' => $metadata, 'memo' => $memo, 'subscription' => $subscription], Model\CreateSubscriptionCustomerResponse::class, true);
    }

    /**
     * 구독 고객 조회 기능입니다.
     * 주어진 아이디로 구독 고객을 조회합니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionCustomer(?string $customerId = null, ?string $storeId = null): Model\GetSubscriptionCustomerResponse
    {
        return $this->callOperation('getSubscriptionCustomer', 'GET', '/customers/{customerId}', ['customerId' => $customerId, 'storeId' => $storeId], Model\GetSubscriptionCustomerResponse::class, false);
    }

    /**
     * 구독 고객 조회 기능입니다.
     * 주어진 아이디로 구독 고객을 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionCustomerAsync(?string $customerId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('getSubscriptionCustomer', 'GET', '/customers/{customerId}', ['customerId' => $customerId, 'storeId' => $storeId], Model\GetSubscriptionCustomerResponse::class, false);
    }

    /**
     * 고객의 인보이스 다건 조회 기능입니다.
     * 한 고객의 모든 구독 인보이스를 청구 일시 역순으로 조회합니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  string|null  $from  조회 시작 일시: 청구 일시 기준입니다. 미입력 시 90일 전입니다.
     * @param  string|null  $to  조회 종료 일시: 청구 일시 기준입니다. 미입력 시 현재입니다.
     */
    public function getSubscriptionCustomerInvoices(?string $customerId = null, ?string $storeId = null, ?array $page = null, ?string $from = null, ?string $to = null): Model\GetSubscriptionCustomerInvoicesResponse
    {
        return $this->callOperation('getSubscriptionCustomerInvoices', 'GET', '/customers/{customerId}/invoices', ['customerId' => $customerId, 'storeId' => $storeId, 'page' => $page, 'from' => $from, 'to' => $to], Model\GetSubscriptionCustomerInvoicesResponse::class, true);
    }

    /**
     * 고객의 인보이스 다건 조회 기능입니다.
     * 한 고객의 모든 구독 인보이스를 청구 일시 역순으로 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  string|null  $from  조회 시작 일시: 청구 일시 기준입니다. 미입력 시 90일 전입니다.
     * @param  string|null  $to  조회 종료 일시: 청구 일시 기준입니다. 미입력 시 현재입니다.
     */
    public function getSubscriptionCustomerInvoicesAsync(?string $customerId = null, ?string $storeId = null, ?array $page = null, ?string $from = null, ?string $to = null): Future
    {
        return $this->callOperationAsync('getSubscriptionCustomerInvoices', 'GET', '/customers/{customerId}/invoices', ['customerId' => $customerId, 'storeId' => $storeId, 'page' => $page, 'from' => $from, 'to' => $to], Model\GetSubscriptionCustomerInvoicesResponse::class, true);
    }

    /**
     * 고객의 구독 다건 조회 기능입니다.
     * 한 고객의 구독을 생성일 역순으로 조회합니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  string|null  $status  구독 상태
     */
    public function getSubscriptionCustomerSubscriptions(?string $customerId = null, ?string $storeId = null, ?array $page = null, ?string $status = null): Model\GetSubscriptionCustomerSubscriptionsResponse
    {
        return $this->callOperation('getSubscriptionCustomerSubscriptions', 'GET', '/customers/{customerId}/subscriptions', ['customerId' => $customerId, 'storeId' => $storeId, 'page' => $page, 'status' => $status], Model\GetSubscriptionCustomerSubscriptionsResponse::class, true);
    }

    /**
     * 고객의 구독 다건 조회 기능입니다.
     * 한 고객의 구독을 생성일 역순으로 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  string|null  $status  구독 상태
     */
    public function getSubscriptionCustomerSubscriptionsAsync(?string $customerId = null, ?string $storeId = null, ?array $page = null, ?string $status = null): Future
    {
        return $this->callOperationAsync('getSubscriptionCustomerSubscriptions', 'GET', '/customers/{customerId}/subscriptions', ['customerId' => $customerId, 'storeId' => $storeId, 'page' => $page, 'status' => $status], Model\GetSubscriptionCustomerSubscriptionsResponse::class, true);
    }

    /**
     * 구독 고객 다건 조회 기능입니다.
     * 조건에 맞는 구독 고객 리스트를 조회합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 key-value가 모두 일치하는 고객만 조회합니다.
     */
    public function getSubscriptionCustomers(?string $storeId = null, ?array $page = null, ?array $metadata = null): Model\GetSubscriptionCustomersResponse
    {
        return $this->callOperation('getSubscriptionCustomers', 'GET', '/customers', ['storeId' => $storeId, 'page' => $page, 'metadata' => $metadata], Model\GetSubscriptionCustomersResponse::class, true);
    }

    /**
     * 구독 고객 다건 조회 기능입니다.
     * 조건에 맞는 구독 고객 리스트를 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 key-value가 모두 일치하는 고객만 조회합니다.
     */
    public function getSubscriptionCustomersAsync(?string $storeId = null, ?array $page = null, ?array $metadata = null): Future
    {
        return $this->callOperationAsync('getSubscriptionCustomers', 'GET', '/customers', ['storeId' => $storeId, 'page' => $page, 'metadata' => $metadata], Model\GetSubscriptionCustomersResponse::class, true);
    }

    /**
     * 구독 고객 결제수단 해지 기능입니다.
     * 고객의 현재 빌링키를 해지합니다. 구독은 유지되지만 빌링키가 없는 동안에는 청구일이 와도 인보이스를 만들지 않습니다. 빌링키를 다시 등록하면 지난 회차는 청구하지 않고 다음 청구일부터 청구합니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $reason  해지 사유: 일부 결제사가 필수로 요구하므로 채워 보내는 것을 권장합니다.
     */
    public function revokeSubscriptionCustomerPaymentMethod(?string $customerId = null, ?string $storeId = null, ?string $reason = null): Model\RevokeSubscriptionCustomerPaymentMethodResponse
    {
        return $this->callOperation('revokeSubscriptionCustomerPaymentMethod', 'POST', '/customers/{customerId}/payment-method/revoke', ['customerId' => $customerId, 'storeId' => $storeId, 'reason' => $reason], Model\RevokeSubscriptionCustomerPaymentMethodResponse::class, true);
    }

    /**
     * 구독 고객 결제수단 해지 기능입니다.
     * 고객의 현재 빌링키를 해지합니다. 구독은 유지되지만 빌링키가 없는 동안에는 청구일이 와도 인보이스를 만들지 않습니다. 빌링키를 다시 등록하면 지난 회차는 청구하지 않고 다음 청구일부터 청구합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $reason  해지 사유: 일부 결제사가 필수로 요구하므로 채워 보내는 것을 권장합니다.
     */
    public function revokeSubscriptionCustomerPaymentMethodAsync(?string $customerId = null, ?string $storeId = null, ?string $reason = null): Future
    {
        return $this->callOperationAsync('revokeSubscriptionCustomerPaymentMethod', 'POST', '/customers/{customerId}/payment-method/revoke', ['customerId' => $customerId, 'storeId' => $storeId, 'reason' => $reason], Model\RevokeSubscriptionCustomerPaymentMethodResponse::class, true);
    }

    /**
     * 구독 고객 정보 수정 기능입니다.
     * 구독 고객의 정보를 수정합니다. 입력하지 않은 필드는 기존 값을 유지하며, 아이디와 빌링키는 바꿀 수 없습니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  고객명
     * @param  string|null  $email  이메일: 변경은 다음 인보이스 메일부터 반영됩니다.
     * @param  string|null  $phoneNumber  휴대폰 번호
     * @param  string|null  $businessRegistrationNumber  사업자등록번호
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 값으로 전체를 교체합니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     */
    public function updateSubscriptionCustomer(?string $customerId = null, ?string $storeId = null, ?string $name = null, ?string $email = null, ?string $phoneNumber = null, ?string $businessRegistrationNumber = null, ?array $metadata = null, ?string $memo = null): Model\UpdateSubscriptionCustomerResponse
    {
        return $this->callOperation('updateSubscriptionCustomer', 'PATCH', '/customers/{customerId}', ['customerId' => $customerId, 'storeId' => $storeId, 'name' => $name, 'email' => $email, 'phoneNumber' => $phoneNumber, 'businessRegistrationNumber' => $businessRegistrationNumber, 'metadata' => $metadata, 'memo' => $memo], Model\UpdateSubscriptionCustomerResponse::class, true);
    }

    /**
     * 구독 고객 정보 수정 기능입니다.
     * 구독 고객의 정보를 수정합니다. 입력하지 않은 필드는 기존 값을 유지하며, 아이디와 빌링키는 바꿀 수 없습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $customerId  고객 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  고객명
     * @param  string|null  $email  이메일: 변경은 다음 인보이스 메일부터 반영됩니다.
     * @param  string|null  $phoneNumber  휴대폰 번호
     * @param  string|null  $businessRegistrationNumber  사업자등록번호
     * @param  array<string, mixed>|null  $metadata  사용자 정의 데이터: 입력한 값으로 전체를 교체합니다.
     * @param  string|null  $memo  메모: 고객사 내부 메모입니다.
     */
    public function updateSubscriptionCustomerAsync(?string $customerId = null, ?string $storeId = null, ?string $name = null, ?string $email = null, ?string $phoneNumber = null, ?string $businessRegistrationNumber = null, ?array $metadata = null, ?string $memo = null): Future
    {
        return $this->callOperationAsync('updateSubscriptionCustomer', 'PATCH', '/customers/{customerId}', ['customerId' => $customerId, 'storeId' => $storeId, 'name' => $name, 'email' => $email, 'phoneNumber' => $phoneNumber, 'businessRegistrationNumber' => $businessRegistrationNumber, 'metadata' => $metadata, 'memo' => $memo], Model\UpdateSubscriptionCustomerResponse::class, true);
    }
}
