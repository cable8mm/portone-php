<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Client;

use Cable8mm\PortonePhp\Async\Future;
use Cable8mm\PortonePhp\Model;

/**
 * 구독 청구서 API 작업을 제공합니다.
 */
final class SubscriptionInvoiceClient extends AbstractClient
{
    /**
     * 구독 인보이스 취소 기능입니다.
     * 청구를 취소합니다. 이미 결제된 인보이스는 취소할 수 없습니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function cancelSubscriptionInvoice(?string $invoiceId = null, ?string $storeId = null): Model\CancelSubscriptionInvoiceResponse
    {
        return $this->callOperation('cancelSubscriptionInvoice', 'POST', '/invoices/{invoiceId}/cancel', ['invoiceId' => $invoiceId, 'storeId' => $storeId], Model\CancelSubscriptionInvoiceResponse::class, false);
    }

    /**
     * 구독 인보이스 취소 기능입니다.
     * 청구를 취소합니다. 이미 결제된 인보이스는 취소할 수 없습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function cancelSubscriptionInvoiceAsync(?string $invoiceId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('cancelSubscriptionInvoice', 'POST', '/invoices/{invoiceId}/cancel', ['invoiceId' => $invoiceId, 'storeId' => $storeId], Model\CancelSubscriptionInvoiceResponse::class, false);
    }

    /**
     * 구독 인보이스 수동 청구 기능입니다.
     * 정기 청구와 별개로 인보이스를 만들어 즉시 결제합니다. 결제 결과는 반환된 인보이스의 상태로 확인합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  array<string, mixed>|null  $items  청구 항목: 등록된 상품이나 임의 항목을 담을 수 있습니다.
     * @param  string|null  $memo  메모
     */
    public function createSubscriptionInvoice(?string $storeId = null, ?string $subscriptionId = null, ?array $items = null, ?string $memo = null): Model\CreateSubscriptionInvoiceResponse
    {
        return $this->callOperation('createSubscriptionInvoice', 'POST', '/invoices', ['storeId' => $storeId, 'subscriptionId' => $subscriptionId, 'items' => $items, 'memo' => $memo], Model\CreateSubscriptionInvoiceResponse::class, true);
    }

    /**
     * 구독 인보이스 수동 청구 기능입니다.
     * 정기 청구와 별개로 인보이스를 만들어 즉시 결제합니다. 결제 결과는 반환된 인보이스의 상태로 확인합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $subscriptionId  구독 아이디
     * @param  array<string, mixed>|null  $items  청구 항목: 등록된 상품이나 임의 항목을 담을 수 있습니다.
     * @param  string|null  $memo  메모
     */
    public function createSubscriptionInvoiceAsync(?string $storeId = null, ?string $subscriptionId = null, ?array $items = null, ?string $memo = null): Future
    {
        return $this->callOperationAsync('createSubscriptionInvoice', 'POST', '/invoices', ['storeId' => $storeId, 'subscriptionId' => $subscriptionId, 'items' => $items, 'memo' => $memo], Model\CreateSubscriptionInvoiceResponse::class, true);
    }

    /**
     * 구독 인보이스 조회 기능입니다.
     * 주어진 아이디로 구독 인보이스를 조회합니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionInvoice(?string $invoiceId = null, ?string $storeId = null): Model\GetSubscriptionInvoiceResponse
    {
        return $this->callOperation('getSubscriptionInvoice', 'GET', '/invoices/{invoiceId}', ['invoiceId' => $invoiceId, 'storeId' => $storeId], Model\GetSubscriptionInvoiceResponse::class, false);
    }

    /**
     * 구독 인보이스 조회 기능입니다.
     * 주어진 아이디로 구독 인보이스를 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionInvoiceAsync(?string $invoiceId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('getSubscriptionInvoice', 'GET', '/invoices/{invoiceId}', ['invoiceId' => $invoiceId, 'storeId' => $storeId], Model\GetSubscriptionInvoiceResponse::class, false);
    }

    /**
     * 구독 인보이스 집계 조회 기능입니다.
     * 목록과 같은 조건으로 인보이스의 상태별 건수와 통화별 금액을 집계합니다. 상태별로 세므로 상태 조건은 받지 않습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $filter  조회 조건: 구독 인보이스 조회 조건 번호·고객명 검색도 기간 안에서 찾습니다.
     */
    public function getSubscriptionInvoiceStats(?string $storeId = null, ?array $filter = null): Model\GetSubscriptionInvoiceStatsResponse
    {
        return $this->callOperation('getSubscriptionInvoiceStats', 'GET', '/invoices-stats', ['storeId' => $storeId, 'filter' => $filter], Model\GetSubscriptionInvoiceStatsResponse::class, true);
    }

    /**
     * 구독 인보이스 집계 조회 기능입니다.
     * 목록과 같은 조건으로 인보이스의 상태별 건수와 통화별 금액을 집계합니다. 상태별로 세므로 상태 조건은 받지 않습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $filter  조회 조건: 구독 인보이스 조회 조건 번호·고객명 검색도 기간 안에서 찾습니다.
     */
    public function getSubscriptionInvoiceStatsAsync(?string $storeId = null, ?array $filter = null): Future
    {
        return $this->callOperationAsync('getSubscriptionInvoiceStats', 'GET', '/invoices-stats', ['storeId' => $storeId, 'filter' => $filter], Model\GetSubscriptionInvoiceStatsResponse::class, true);
    }

    /**
     * 구독 인보이스 다건 조회 기능입니다.
     * 상점의 구독 인보이스를 조건에 맞춰 조회합니다. 기본은 생성 일시 역순입니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  array<string, mixed>|null  $statuses  인보이스 상태 리스트: 미입력 시 모든 상태를 조회합니다.
     * @param  array<string, mixed>|null  $filter  조회 조건: 구독 인보이스 조회 조건 번호·고객명 검색도 기간 안에서 찾습니다.
     * @param  string|null  $sortBy  정렬 기준: 미입력 시 조회 기준 시점입니다.
     * @param  string|null  $sortOrder  정렬 방향: 미입력 시 내림차순입니다.
     */
    public function getSubscriptionInvoicesAll(?string $storeId = null, ?array $page = null, ?array $statuses = null, ?array $filter = null, ?string $sortBy = null, ?string $sortOrder = null): Model\GetSubscriptionInvoicesAllResponse
    {
        return $this->callOperation('getSubscriptionInvoicesAll', 'GET', '/invoices', ['storeId' => $storeId, 'page' => $page, 'statuses' => $statuses, 'filter' => $filter, 'sortBy' => $sortBy, 'sortOrder' => $sortOrder], Model\GetSubscriptionInvoicesAllResponse::class, true);
    }

    /**
     * 구독 인보이스 다건 조회 기능입니다.
     * 상점의 구독 인보이스를 조건에 맞춰 조회합니다. 기본은 생성 일시 역순입니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     * @param  array<string, mixed>|null  $statuses  인보이스 상태 리스트: 미입력 시 모든 상태를 조회합니다.
     * @param  array<string, mixed>|null  $filter  조회 조건: 구독 인보이스 조회 조건 번호·고객명 검색도 기간 안에서 찾습니다.
     * @param  string|null  $sortBy  정렬 기준: 미입력 시 조회 기준 시점입니다.
     * @param  string|null  $sortOrder  정렬 방향: 미입력 시 내림차순입니다.
     */
    public function getSubscriptionInvoicesAllAsync(?string $storeId = null, ?array $page = null, ?array $statuses = null, ?array $filter = null, ?string $sortBy = null, ?string $sortOrder = null): Future
    {
        return $this->callOperationAsync('getSubscriptionInvoicesAll', 'GET', '/invoices', ['storeId' => $storeId, 'page' => $page, 'statuses' => $statuses, 'filter' => $filter, 'sortBy' => $sortBy, 'sortOrder' => $sortOrder], Model\GetSubscriptionInvoicesAllResponse::class, true);
    }

    /**
     * 구독 인보이스 재생성 기능입니다.
     * 취소한 정기 청구 회차를 지금 시점의 상품·할인으로 다시 계산해 새 인보이스로 만들고 결제합니다. 원래 인보이스는 취소된 채로 남습니다. 금액을 그대로 다시 결제하려면 결제 재시도를 사용합니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function regenerateSubscriptionInvoice(?string $invoiceId = null, ?string $storeId = null): Model\RegenerateSubscriptionInvoiceResponse
    {
        return $this->callOperation('regenerateSubscriptionInvoice', 'POST', '/invoices/{invoiceId}/regenerate', ['invoiceId' => $invoiceId, 'storeId' => $storeId], Model\RegenerateSubscriptionInvoiceResponse::class, false);
    }

    /**
     * 구독 인보이스 재생성 기능입니다.
     * 취소한 정기 청구 회차를 지금 시점의 상품·할인으로 다시 계산해 새 인보이스로 만들고 결제합니다. 원래 인보이스는 취소된 채로 남습니다. 금액을 그대로 다시 결제하려면 결제 재시도를 사용합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function regenerateSubscriptionInvoiceAsync(?string $invoiceId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('regenerateSubscriptionInvoice', 'POST', '/invoices/{invoiceId}/regenerate', ['invoiceId' => $invoiceId, 'storeId' => $storeId], Model\RegenerateSubscriptionInvoiceResponse::class, false);
    }

    /**
     * 구독 인보이스 결제 재시도 기능입니다.
     * 결제에 실패한 인보이스를 같은 금액으로 다시 결제합니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function retrySubscriptionInvoice(?string $invoiceId = null, ?string $storeId = null): Model\RetrySubscriptionInvoiceResponse
    {
        return $this->callOperation('retrySubscriptionInvoice', 'POST', '/invoices/{invoiceId}/retry', ['invoiceId' => $invoiceId, 'storeId' => $storeId], Model\RetrySubscriptionInvoiceResponse::class, false);
    }

    /**
     * 구독 인보이스 결제 재시도 기능입니다.
     * 결제에 실패한 인보이스를 같은 금액으로 다시 결제합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function retrySubscriptionInvoiceAsync(?string $invoiceId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('retrySubscriptionInvoice', 'POST', '/invoices/{invoiceId}/retry', ['invoiceId' => $invoiceId, 'storeId' => $storeId], Model\RetrySubscriptionInvoiceResponse::class, false);
    }

    /**
     * 구독 인보이스 수동 완납 기능입니다.
     * 계좌 입금 등으로 대금을 따로 받은 인보이스를 완납 처리합니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $method  완납 방법: 구독 인보이스 수동 완납 방법
     * @param  string|null  $paidAt  입금 시각: 실제로 돈을 받은 시각입니다. 지금보다 뒤일 수 없습니다.
     * @param  string|null  $memo  메모: 완납 처리한 경위를 남겨둘 수 있습니다.
     */
    public function settleSubscriptionInvoice(?string $invoiceId = null, ?string $storeId = null, ?string $method = null, ?string $paidAt = null, ?string $memo = null): Model\SettleSubscriptionInvoiceResponse
    {
        return $this->callOperation('settleSubscriptionInvoice', 'POST', '/invoices/{invoiceId}/settle', ['invoiceId' => $invoiceId, 'storeId' => $storeId, 'method' => $method, 'paidAt' => $paidAt, 'memo' => $memo], Model\SettleSubscriptionInvoiceResponse::class, true);
    }

    /**
     * 구독 인보이스 수동 완납 기능입니다.
     * 계좌 입금 등으로 대금을 따로 받은 인보이스를 완납 처리합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceId  인보이스 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $method  완납 방법: 구독 인보이스 수동 완납 방법
     * @param  string|null  $paidAt  입금 시각: 실제로 돈을 받은 시각입니다. 지금보다 뒤일 수 없습니다.
     * @param  string|null  $memo  메모: 완납 처리한 경위를 남겨둘 수 있습니다.
     */
    public function settleSubscriptionInvoiceAsync(?string $invoiceId = null, ?string $storeId = null, ?string $method = null, ?string $paidAt = null, ?string $memo = null): Future
    {
        return $this->callOperationAsync('settleSubscriptionInvoice', 'POST', '/invoices/{invoiceId}/settle', ['invoiceId' => $invoiceId, 'storeId' => $storeId, 'method' => $method, 'paidAt' => $paidAt, 'memo' => $memo], Model\SettleSubscriptionInvoiceResponse::class, true);
    }
}
