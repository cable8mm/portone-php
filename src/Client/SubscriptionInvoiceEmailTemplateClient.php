<?php

declare(strict_types=1);

namespace Cable8mm\PortonePhp\Client;

use Cable8mm\PortonePhp\Async\Future;
use Cable8mm\PortonePhp\Model;

/**
 * 구독 청구서 이메일 템플릿 API 작업을 제공합니다.
 */
final class SubscriptionInvoiceEmailTemplateClient extends AbstractClient
{
    /**
     * 인보이스 메일 템플릿 활성화 기능입니다.
     * 템플릿을 활성화합니다. 상점의 다른 활성 템플릿은 비활성화됩니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function activateSubscriptionInvoiceEmailTemplate(?string $invoiceEmailTemplateId = null, ?string $storeId = null): Model\ActivateSubscriptionInvoiceEmailTemplateResponse
    {
        return $this->callOperation('activateSubscriptionInvoiceEmailTemplate', 'POST', '/invoice-email-templates/{invoiceEmailTemplateId}/activate', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId], Model\ActivateSubscriptionInvoiceEmailTemplateResponse::class, false);
    }

    /**
     * 인보이스 메일 템플릿 활성화 기능입니다.
     * 템플릿을 활성화합니다. 상점의 다른 활성 템플릿은 비활성화됩니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function activateSubscriptionInvoiceEmailTemplateAsync(?string $invoiceEmailTemplateId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('activateSubscriptionInvoiceEmailTemplate', 'POST', '/invoice-email-templates/{invoiceEmailTemplateId}/activate', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId], Model\ActivateSubscriptionInvoiceEmailTemplateResponse::class, false);
    }

    /**
     * 인보이스 메일 템플릿 생성 기능입니다.
     * 인보이스 메일 템플릿을 생성합니다. 생성한 템플릿은 비활성 상태입니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  템플릿 이름
     * @param  string|null  $logoImageUrl  로고 이미지 주소: 메일 상단에 표시할 로고 이미지 주소입니다. 인증 없이 열리는 https 주소를 입력해 주세요. 가로 100px, 세로 24px 영역에 비율을 유지해 표시됩니다.
     * @param  array<string, mixed>|null  $senders  발신자 정보: 메일 언어별 발신자 정보 영어·일본어 정보가 없거나 필드가 비어 있으면 한국어 값을 씁니다.
     * @param  array<string, mixed>|null  $events  보낼 메일 유형
     * @param  array<string, mixed>|null  $fromEmail  발신 메일 주소: OpenAPI 문서에는 없지만 API가 요구합니다(FR-044). {"type": "PORTONE"}이 받아들여집니다.
     */
    public function createSubscriptionInvoiceEmailTemplate(?string $storeId = null, ?string $name = null, ?string $logoImageUrl = null, ?array $senders = null, ?array $events = null, ?array $fromEmail = null): Model\CreateSubscriptionInvoiceEmailTemplateResponse
    {
        return $this->callOperation('createSubscriptionInvoiceEmailTemplate', 'POST', '/invoice-email-templates', ['storeId' => $storeId, 'name' => $name, 'logoImageUrl' => $logoImageUrl, 'senders' => $senders, 'events' => $events, 'fromEmail' => $fromEmail], Model\CreateSubscriptionInvoiceEmailTemplateResponse::class, true);
    }

    /**
     * 인보이스 메일 템플릿 생성 기능입니다.
     * 인보이스 메일 템플릿을 생성합니다. 생성한 템플릿은 비활성 상태입니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  템플릿 이름
     * @param  string|null  $logoImageUrl  로고 이미지 주소: 메일 상단에 표시할 로고 이미지 주소입니다. 인증 없이 열리는 https 주소를 입력해 주세요. 가로 100px, 세로 24px 영역에 비율을 유지해 표시됩니다.
     * @param  array<string, mixed>|null  $senders  발신자 정보: 메일 언어별 발신자 정보 영어·일본어 정보가 없거나 필드가 비어 있으면 한국어 값을 씁니다.
     * @param  array<string, mixed>|null  $events  보낼 메일 유형
     * @param  array<string, mixed>|null  $fromEmail  발신 메일 주소: OpenAPI 문서에는 없지만 API가 요구합니다(FR-044). {"type": "PORTONE"}이 받아들여집니다.
     */
    public function createSubscriptionInvoiceEmailTemplateAsync(?string $storeId = null, ?string $name = null, ?string $logoImageUrl = null, ?array $senders = null, ?array $events = null, ?array $fromEmail = null): Future
    {
        return $this->callOperationAsync('createSubscriptionInvoiceEmailTemplate', 'POST', '/invoice-email-templates', ['storeId' => $storeId, 'name' => $name, 'logoImageUrl' => $logoImageUrl, 'senders' => $senders, 'events' => $events, 'fromEmail' => $fromEmail], Model\CreateSubscriptionInvoiceEmailTemplateResponse::class, true);
    }

    /**
     * 인보이스 메일 템플릿 비활성화 기능입니다.
     * 템플릿을 비활성화합니다. 활성 템플릿이 없으면 인보이스 메일을 보내지 않습니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function deactivateSubscriptionInvoiceEmailTemplate(?string $invoiceEmailTemplateId = null, ?string $storeId = null): Model\DeactivateSubscriptionInvoiceEmailTemplateResponse
    {
        return $this->callOperation('deactivateSubscriptionInvoiceEmailTemplate', 'POST', '/invoice-email-templates/{invoiceEmailTemplateId}/deactivate', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId], Model\DeactivateSubscriptionInvoiceEmailTemplateResponse::class, false);
    }

    /**
     * 인보이스 메일 템플릿 비활성화 기능입니다.
     * 템플릿을 비활성화합니다. 활성 템플릿이 없으면 인보이스 메일을 보내지 않습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function deactivateSubscriptionInvoiceEmailTemplateAsync(?string $invoiceEmailTemplateId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('deactivateSubscriptionInvoiceEmailTemplate', 'POST', '/invoice-email-templates/{invoiceEmailTemplateId}/deactivate', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId], Model\DeactivateSubscriptionInvoiceEmailTemplateResponse::class, false);
    }

    /**
     * 인보이스 메일 템플릿 삭제 기능입니다.
     * 인보이스 메일 템플릿을 삭제합니다. 활성 템플릿은 비활성화한 뒤 삭제할 수 있습니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function deleteSubscriptionInvoiceEmailTemplate(?string $invoiceEmailTemplateId = null, ?string $storeId = null): Model\DeleteSubscriptionInvoiceEmailTemplateResponse
    {
        return $this->callOperation('deleteSubscriptionInvoiceEmailTemplate', 'DELETE', '/invoice-email-templates/{invoiceEmailTemplateId}', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId], Model\DeleteSubscriptionInvoiceEmailTemplateResponse::class, false);
    }

    /**
     * 인보이스 메일 템플릿 삭제 기능입니다.
     * 인보이스 메일 템플릿을 삭제합니다. 활성 템플릿은 비활성화한 뒤 삭제할 수 있습니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function deleteSubscriptionInvoiceEmailTemplateAsync(?string $invoiceEmailTemplateId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('deleteSubscriptionInvoiceEmailTemplate', 'DELETE', '/invoice-email-templates/{invoiceEmailTemplateId}', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId], Model\DeleteSubscriptionInvoiceEmailTemplateResponse::class, false);
    }

    /**
     * 인보이스 메일 템플릿 조회 기능입니다.
     * 주어진 아이디로 인보이스 메일 템플릿을 조회합니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionInvoiceEmailTemplate(?string $invoiceEmailTemplateId = null, ?string $storeId = null): Model\GetSubscriptionInvoiceEmailTemplateResponse
    {
        return $this->callOperation('getSubscriptionInvoiceEmailTemplate', 'GET', '/invoice-email-templates/{invoiceEmailTemplateId}', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId], Model\GetSubscriptionInvoiceEmailTemplateResponse::class, false);
    }

    /**
     * 인보이스 메일 템플릿 조회 기능입니다.
     * 주어진 아이디로 인보이스 메일 템플릿을 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디
     */
    public function getSubscriptionInvoiceEmailTemplateAsync(?string $invoiceEmailTemplateId = null, ?string $storeId = null): Future
    {
        return $this->callOperationAsync('getSubscriptionInvoiceEmailTemplate', 'GET', '/invoice-email-templates/{invoiceEmailTemplateId}', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId], Model\GetSubscriptionInvoiceEmailTemplateResponse::class, false);
    }

    /**
     * 인보이스 메일 템플릿 다건 조회 기능입니다.
     * 상점의 인보이스 메일 템플릿 리스트를 조회합니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     */
    public function getSubscriptionInvoiceEmailTemplates(?string $storeId = null, ?array $page = null): Model\GetSubscriptionInvoiceEmailTemplatesResponse
    {
        return $this->callOperation('getSubscriptionInvoiceEmailTemplates', 'GET', '/invoice-email-templates', ['storeId' => $storeId, 'page' => $page], Model\GetSubscriptionInvoiceEmailTemplatesResponse::class, true);
    }

    /**
     * 인보이스 메일 템플릿 다건 조회 기능입니다.
     * 상점의 인보이스 메일 템플릿 리스트를 조회합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  array<string, mixed>|null  $page  페이지 정보: 다건 조회 API 에 사용되는 페이지 입력 정보
     */
    public function getSubscriptionInvoiceEmailTemplatesAsync(?string $storeId = null, ?array $page = null): Future
    {
        return $this->callOperationAsync('getSubscriptionInvoiceEmailTemplates', 'GET', '/invoice-email-templates', ['storeId' => $storeId, 'page' => $page], Model\GetSubscriptionInvoiceEmailTemplatesResponse::class, true);
    }

    /**
     * 인보이스 메일 템플릿 수정 기능입니다.
     * 인보이스 메일 템플릿을 수정합니다. 입력하지 않은 필드는 기존 값을 유지합니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  템플릿 이름
     * @param  string|null  $logoImageUrl  로고 이미지 주소: 메일 상단에 표시할 로고 이미지 주소입니다. 인증 없이 열리는 https 주소를 입력해 주세요. 가로 100px, 세로 24px 영역에 비율을 유지해 표시됩니다.
     * @param  array<string, mixed>|null  $senders  발신자 정보: 메일 언어별 발신자 정보 수정 입력 언어마다 입력한 필드만 고칩니다. 정보가 없던 언어는 입력한 값으로 새로 만듭니다.
     * @param  array<string, mixed>|null  $events  보낼 메일 유형: 입력한 값으로 전체를 교체합니다.
     */
    public function updateSubscriptionInvoiceEmailTemplate(?string $invoiceEmailTemplateId = null, ?string $storeId = null, ?string $name = null, ?string $logoImageUrl = null, ?array $senders = null, ?array $events = null): Model\UpdateSubscriptionInvoiceEmailTemplateResponse
    {
        return $this->callOperation('updateSubscriptionInvoiceEmailTemplate', 'PATCH', '/invoice-email-templates/{invoiceEmailTemplateId}', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId, 'name' => $name, 'logoImageUrl' => $logoImageUrl, 'senders' => $senders, 'events' => $events], Model\UpdateSubscriptionInvoiceEmailTemplateResponse::class, true);
    }

    /**
     * 인보이스 메일 템플릿 수정 기능입니다.
     * 인보이스 메일 템플릿을 수정합니다. 입력하지 않은 필드는 기존 값을 유지합니다.
     * 비동기 요청을 시작하며, 반환된 Future에서 결과를 기다릴 수 있습니다.
     *
     * @param  string|null  $invoiceEmailTemplateId  인보이스 메일 템플릿 아이디
     * @param  string|null  $storeId  상점 아이디: 접근 권한이 있는 상점 아이디만 입력 가능하며, 미입력시 인증 정보의 상점 아이디를 사용합니다.
     * @param  string|null  $name  템플릿 이름
     * @param  string|null  $logoImageUrl  로고 이미지 주소: 메일 상단에 표시할 로고 이미지 주소입니다. 인증 없이 열리는 https 주소를 입력해 주세요. 가로 100px, 세로 24px 영역에 비율을 유지해 표시됩니다.
     * @param  array<string, mixed>|null  $senders  발신자 정보: 메일 언어별 발신자 정보 수정 입력 언어마다 입력한 필드만 고칩니다. 정보가 없던 언어는 입력한 값으로 새로 만듭니다.
     * @param  array<string, mixed>|null  $events  보낼 메일 유형: 입력한 값으로 전체를 교체합니다.
     */
    public function updateSubscriptionInvoiceEmailTemplateAsync(?string $invoiceEmailTemplateId = null, ?string $storeId = null, ?string $name = null, ?string $logoImageUrl = null, ?array $senders = null, ?array $events = null): Future
    {
        return $this->callOperationAsync('updateSubscriptionInvoiceEmailTemplate', 'PATCH', '/invoice-email-templates/{invoiceEmailTemplateId}', ['invoiceEmailTemplateId' => $invoiceEmailTemplateId, 'storeId' => $storeId, 'name' => $name, 'logoImageUrl' => $logoImageUrl, 'senders' => $senders, 'events' => $events], Model\UpdateSubscriptionInvoiceEmailTemplateResponse::class, true);
    }
}
