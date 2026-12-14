<?php

declare(strict_types=1);

// T-076 live E2E: createSubscriptionInvoiceEmailTemplate with fromEmail {"type": "PORTONE"}
// creates a template that returns that fromEmail (FR-044, AC-036). The template is deleted at the end.

use Cable8mm\PortonePhp\Client\SubscriptionInvoiceEmailTemplateClient;
use Dotenv\Dotenv;

require __DIR__.'/../vendor/autoload.php';

Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

$apiSecret = $_ENV['PORTONE_API_SECRET'] ?? getenv('PORTONE_API_SECRET');
if (! is_string($apiSecret) || $apiSecret === '') {
    throw new RuntimeException('PORTONE_API_SECRET is not set in .env.');
}

function check(bool $condition, string $message): void
{
    if (! $condition) {
        throw new RuntimeException($message);
    }
    echo 'ok: '.$message.PHP_EOL;
}

$templates = new SubscriptionInvoiceEmailTemplateClient($apiSecret);
$name = 'portone-php-e2e-template-'.bin2hex(random_bytes(4));
$templateId = null;
$exitCode = 0;

try {
    $created = $templates->createSubscriptionInvoiceEmailTemplate(
        name: $name,
        senders: ['koKr' => ['companyName' => 'portone-php e2e', 'email' => 'billing@example.com']],
        events: ['PAID'],
        fromEmail: ['type' => 'PORTONE'],
    );
    $templateId = $created->data['invoiceEmailTemplate']['id'] ?? null;
    check(is_string($templateId), 'the template was created with fromEmail');
    check(($created->data['invoiceEmailTemplate']['fromEmail'] ?? null) === ['type' => 'PORTONE'], 'the created template returns fromEmail PORTONE');

    $read = $templates->getSubscriptionInvoiceEmailTemplate(invoiceEmailTemplateId: $templateId);
    check(($read->data['invoiceEmailTemplate']['fromEmail'] ?? null) === ['type' => 'PORTONE'], 'a read returns fromEmail PORTONE');
} catch (Throwable $exception) {
    fwrite(STDERR, 'failed: '.$exception::class.': '.$exception->getMessage().PHP_EOL);
    $exitCode = 1;
} finally {
    if (is_string($templateId)) {
        $templates->deleteSubscriptionInvoiceEmailTemplate(invoiceEmailTemplateId: $templateId);
        echo 'cleanup: template deleted'.PHP_EOL;
    }
}

exit($exitCode);
