# PRODUCT_SPEC.md

## Purpose

- The product is a PHP library named portone-php.
- The product is a PHP client for the complete PortOne V2 REST API described by the official OpenAPI document.
- The product lets a PHP program call the PortOne V2 REST API.
- The product lets a PHP program verify PortOne V2 webhooks.
- The product lets a PHP program sign webhooks for testing and local checks.
- The product lets a PHP program build browser payment-request values and parse browser redirect results.
- The product lets a PHP program build browser billing-key-issue values and parse billing-key-issue redirect results.

## Problem

- The official PortOne server SDK repositories provide no PHP SDK.
- The previously existing unofficial PHP packages are deprecated or unmaintained.

## Product Goals

- The product enables the user to call every operation of the PortOne V2 REST API described by the OpenAPI document, from PHP.
- The product enables the user to verify a PortOne V2 webhook and receive it as a typed object.
- The product enables the user to install the library with Composer.
- The product enables the user to build a separate package on top of this library.

## Users

- PHP developer: a developer who installs portone-php with Composer and calls it from PHP code.

## Inputs

- apiSecret: PortOne V2 API Secret string, given when a client is constructed.
- webhookSecret: PortOne V2 webhook secret string, given when WebhookVerifier or WebhookSigner is constructed.
- Operation parameters: named parameters of each operation, in camelCase, matching the OpenAPI operation contract.
- Webhook body: the raw request body as an unparsed string.
- Redirect query: the query parameters of a PortOne browser-SDK redirect (`paymentId`, `code`, `message`, `pgCode`, `pgMessage`).
- Billing-key redirect query: the query parameters of a PortOne browser-SDK billing-key-issue redirect (see External Systems, PortOne browser SDK billing-key issuance).
- msgId: value of the webhook-id header.
- msgSignature: value of the webhook-signature header.
- msgTimestamp: value of the webhook-timestamp header.

## Outputs

- Operation result: a typed PHP object representing the PortOne V2 REST API response.
- Async operation result: a typed Future object. Waiting on it returns the operation result.
- Webhook result: a typed PHP object representing the verified webhook, or an UnrecognizedWebhook object.
- Webhook signature: the webhook-signature header value, or the webhook-id, webhook-signature, and webhook-timestamp header values, produced by WebhookSigner.
- Redirect result: a typed RedirectResult parsed from a redirect query.
- Browser payment-request values: the array produced by BrowserPaymentRequest for the browser SDK `requestPayment` call.
- Browser billing-key-issue values: the array produced by BrowserBillingKeyRequest for the browser SDK `requestIssueBillingKey` call.
- Billing-key redirect result: a typed BillingKeyRedirectResult parsed from a billing-key redirect query.
- Failure: a thrown exception (see Error Conditions).

## Constraints

- Supported PHP version: ^8.2.
- The library is pure PHP. It MUST NOT depend on any PHP framework.
- Package name: cable8mm/portone-php.
- Distribution: Composer, publicly available.
- License: MIT.
- Versioning: own version number, independent of the official SDK versions.
- PortOne API version: V2 only.
- Every operation has a synchronous method and an asynchronous counterpart.
- A synchronous method blocks until the response is received or a timeout occurs.
- An asynchronous counterpart starts the request and returns a Future without waiting for the response.
- Waiting on a Future returns the typed operation result or raises the same PortOneException as the synchronous method.
- Each HTTP request has a connection timeout of 10 seconds and a total timeout of 30 seconds.
- The library MUST NOT retry a failed HTTP request automatically.
- Root PHP namespace: None stated.
- Client configuration accepts apiSecret only. Webhook configuration accepts webhookSecret only.
- Persistence: none. The library keeps no data across processes.

## External Systems

- PortOne V2 REST API (default origin https://api.portone.io): relied on for every operation of the clients in FR-002 to FR-006 and FR-040.
- Official OpenAPI document (https://developers.portone.io/api/schema/v2/openapi.json): the final reference for the complete set of operations, paths, methods, parameters, request bodies, response schemas, and declared errors.
- PortOne REST API documentation: the reference for operation behavior and rules not expressible in OpenAPI.
- Sample repository https://github.com/portone-io/portone-sample: the reference for the scenarios covered by the samples in FR-019 to FR-021.

### PortOne V2 REST API subscription operations

- The official OpenAPI document declares the subscription operations (`x-portone-category` `subscription.subscription`, `subscription.customer`, `subscription.product`, `subscription.discount`, `subscription.invoice`, `subscription.invoiceEmailTemplate`) on the default origin https://api.portone.io.
- The official OpenAPI document declares no `security` requirement on any subscription operation, while every other authenticated operation declares `bearerJwt` and `portOne`.
- Observed live (one read operation per category, 2026-12-09): a request without the authentication of FR-012 is rejected with HTTP 401 and error type `UNAUTHORIZED`.
- Observed live (one read operation per category, 2026-12-09): a request with the authentication of FR-012 succeeds at the default origin https://api.portone.io.
- Observed live (2026-12-14): createSubscriptionInvoiceEmailTemplate is refused with HTTP 400 `INVALID_REQUEST` unless the body carries a top-level `fromEmail`, which the official OpenAPI document does not declare. `fromEmail` is an object discriminated by `type`; `{"type": "PORTONE"}` is accepted and returned on the created template.

### PortOne V2 subscription webhooks

- Documented by the PortOne guide https://developers.portone.io/opi/ko/extra/subscription/webhook?v=v2 (read 2026-12-10):
  - Types of the Customer family: `Customer.Created`, `Customer.Updated`, `Customer.PaymentMethodRegistered`, `Customer.PaymentMethodRevoked`.
  - Types of the Subscription family: `Subscription.Created`, `Subscription.Updated`, `Subscription.Activated`, `Subscription.Incomplete`, `Subscription.Paused`, `Subscription.Resumed`, `Subscription.DiscountAdded`, `Subscription.DiscountRemoved`, `Subscription.Ended`.
  - Types of the Invoice family: `Invoice.Paid`, `Invoice.PaymentFailed`, `Invoice.Canceled`, `Invoice.Regenerated`, `Invoice.PaymentRefunded`.
  - The body carries `type`, `timestamp` (RFC 3339), and `data`.
  - `data` carries only identifiers: `customerId` for the Customer family; `subscriptionId` and `customerId` for the Subscription family; `invoiceId`, `subscriptionId`, and `customerId` for the Invoice family. The guide's sample body also carries `storeId`.
  - The webhooks are sent to the existing V2 webhook URL only when the webhook version is `2024-04-25`, and are signed by the same rule as the other V2 webhooks.
  - The same webhook can arrive more than once.
  - A failed invoice is not retried automatically.
- Observed live (test store, 2026-12-10; `.replworks/observations/2026-12-10-subscription-webhooks.md`):
  - Received and verified by the same rule as the other V2 webhooks: `Customer.Created`, `Customer.Updated`, `Customer.PaymentMethodRegistered`, `Customer.PaymentMethodRevoked`, `Subscription.Created`, `Subscription.Activated`, `Subscription.Updated`, `Subscription.DiscountAdded`, `Subscription.DiscountRemoved`, `Subscription.Paused`, `Subscription.Resumed`, `Subscription.Ended`, `Invoice.Paid`, `Invoice.PaymentFailed`.
  - `timestamp` is RFC 3339 UTC with fractional seconds.
  - Every `data` carries `storeId` next to the family identifiers, each a string.
  - `Subscription.DiscountAdded` and `Subscription.DiscountRemoved` also carry `discountId`.
  - Not observed: `Subscription.Incomplete`, `Invoice.Canceled`, `Invoice.Regenerated`, `Invoice.PaymentRefunded`. These are documented only.

### PortOne browser SDK billing-key issuance

- Documented by the browser SDK type definitions (`@portone/browser-sdk` 0.1.13, `IssueBillingKeyRequest`, `IssueBillingKeyResponse`, `PaymentRequestUnionEasyPay`, `IssueBillingKeyRequestUnionEasyPay`):
  - `requestIssueBillingKey` takes storeId, channelKey, billingKeyMethod (`CARD`, `MOBILE`, `EASY_PAY`, `PAYPAL`), issueId, issueName, customer, displayAmount, currency, windowType, redirectUrl, forceRedirect, and a method-specific object (`card`, `easyPay`, `mobile`, `paypal`).
  - The issuance result carries transactionType `ISSUE_BILLING_KEY`, billingKey, and, on failure, code, message, pgCode, pgMessage.
  - `easyPay` takes easyPayProvider and availablePayMethods (`CARD`, `CHARGE`, `TRANSFER`, `MONEY`), for both `requestPayment` and `requestIssueBillingKey`.
- Observed live (NHN KCP test channel): the query PortOne appends to redirectUrl after a billing-key issuance
  - on success carries only billingKey;
  - on failure carries billingKey, code, message, pgCode, and pgMessage, and that billingKey was never issued (a lookup returns BILLING_KEY_NOT_FOUND, a deletion BILLING_KEY_NOT_ISSUED);
  - never carries transactionType.

## User Interface

- SCR: None. The product has no screen.
- The product has no command-line interface.
- The product interface is the public PHP API listed below.

### Public API elements

- EL-001: PortOneClient. Purpose: top-level client. User actions: construct with apiSecret; read the accessors payment, identityVerification, pgSpecific, auth, reconciliation, platform, b2b, common, checkout, paymentSession, subscription.
- EL-002: PaymentClient. Purpose: payment operations. User actions: construct with apiSecret; call payment operations; read the accessors billingKey, cashReceipt, additionalFeature, paymentSchedule, promotion.
- EL-003: BillingKeyClient. Purpose: billing key operations. User actions: construct with apiSecret; call its operations.
- EL-004: CashReceiptClient. Purpose: cash receipt operations. User actions: construct with apiSecret; call its operations.
- EL-005: AdditionalFeatureClient. Purpose: additional feature operations. User actions: construct with apiSecret; call its operations.
- EL-006: PaymentScheduleClient. Purpose: payment schedule operations. User actions: construct with apiSecret; call its operations.
- EL-007: PromotionClient. Purpose: promotion operations. User actions: construct with apiSecret; call its operations.
- EL-008: IdentityVerificationClient. Purpose: identity verification operations. User actions: construct with apiSecret; call its operations.
- EL-009: PgSpecificClient. Purpose: PG-specific operations. User actions: construct with apiSecret; call its operations.
- EL-010: AuthClient. Purpose: authentication operations. User actions: construct with apiSecret; call its operations.
- EL-011: ReconciliationClient. Purpose: reconciliation operations. User actions: construct with apiSecret; call its operations.
- EL-012: PlatformClient. Purpose: platform operations. User actions: construct with apiSecret; call its operations; read the accessors company, accountTransfer, policy, account, bulkAccountTransfer, bulkPayout, payout, partnerSettlement, partner, transfer.
- EL-013: CompanyClient, AccountTransferClient, PolicyClient, AccountClient, BulkAccountTransferClient, BulkPayoutClient, PayoutClient, PartnerSettlementClient, PartnerClient, TransferClient. Purpose: platform sub-clients. User actions: construct with apiSecret; call their operations.
- EL-014: B2bClient. Purpose: B2B operations. User actions: construct with apiSecret; call its operations; read the accessors taxInvoice, counterparty.
- EL-015: TaxInvoiceClient, CounterpartyClient. Purpose: B2B sub-clients. User actions: construct with apiSecret; call their operations.
- EL-022: CommonClient, CheckoutClient, PaymentSessionClient. Purpose: common bank, checkout profile, and payment session operations. User actions: construct with apiSecret; call their operations.
- EL-028: SubscriptionClient. Purpose: subscription operations. User actions: construct with apiSecret; call subscription operations; read the accessors customer, product, discount, invoice, invoiceEmailTemplate.
- EL-029: SubscriptionCustomerClient, SubscriptionProductClient, SubscriptionDiscountClient, SubscriptionInvoiceClient, SubscriptionInvoiceEmailTemplateClient. Purpose: subscription sub-clients. User actions: construct with apiSecret; call their operations.
- EL-030: ExplicitNull. Purpose: mark an operation parameter to be sent as the JSON value null. User actions: call ExplicitNull::value(); pass the result as an operation parameter that accepts it.
- EL-016: WebhookVerifier. Purpose: webhook verification. User actions: construct with webhookSecret; call verify with body, msgId, msgSignature, msgTimestamp.
- EL-017: Webhook types. Purpose: typed representation of a verified webhook. User actions: check the type of the returned object; read its fields.
- EL-023: WebhookSigner. Purpose: webhook signing for testing and local checks. User actions: construct with webhookSecret; call sign with msgId, timestamp, body; call headers with body and optional msgId and timestamp.
- EL-024: RedirectResult. Purpose: typed representation of a PortOne browser-SDK redirect result. User actions: parse with fromQuery; read paymentId, code, message, pgCode, pgMessage; call isFailure.
- EL-025: BrowserPaymentRequest. Purpose: typed builder for the browser SDK `requestPayment` parameters. User actions: construct with the required values; set the optional values; call toArray.
- EL-026: BrowserBillingKeyRequest. Purpose: typed builder for the browser SDK `requestIssueBillingKey` parameters. User actions: construct with the required values; set the optional values; call toArray.
- EL-027: BillingKeyRedirectResult. Purpose: typed representation of a PortOne browser-SDK billing-key-issue redirect result. User actions: parse with fromQuery; read billingKey, code, message, pgCode, pgMessage; call isFailure.
- EL-018: UnrecognizedWebhook. Purpose: representation of a webhook whose type this library version does not know. User actions: read the decoded body.
- EL-019: PortOneException and its subtypes. Purpose: failure reporting. User actions: catch by type; read the error data.
- EL-020: samples directory. Purpose: runnable PHP samples. User actions: read and run the samples.
- EL-021: Future. Purpose: represent an in-flight asynchronous operation. User actions: check completion and wait for a typed result or failure.

## Functional Requirements

- FR-001: The library MUST be installable with Composer under the package name cable8mm/portone-php.
- FR-002: PortOneClient MUST be constructible with apiSecret as its only configuration value.
- FR-003: PortOneClient MUST expose the accessors payment, identityVerification, pgSpecific, auth, reconciliation, platform, b2b, common, checkout, paymentSession, and subscription, returning the clients EL-002, EL-008, EL-009, EL-010, EL-011, EL-012, EL-014, EL-022, and EL-028.
- FR-004: PaymentClient MUST expose the accessors billingKey, cashReceipt, additionalFeature, paymentSchedule, and promotion, returning the clients EL-003 to EL-007.
- FR-005: PlatformClient MUST expose the accessors company, accountTransfer, policy, account, bulkAccountTransfer, bulkPayout, payout, partnerSettlement, partner, and transfer, returning the clients in EL-013.
- FR-006: B2bClient MUST expose the accessors taxInvoice and counterparty, returning the clients in EL-015.
- FR-007: Every client in EL-002 to EL-015, EL-022, EL-028, and EL-029 MUST be constructible on its own with apiSecret as its only configuration value.
- FR-008: The library MUST expose one method for each OpenAPI operation.
- FR-009: Every operation method MUST use the OpenAPI `operationId` in camelCase.
- FR-010: Every operation method MUST accept the named parameters and request body fields defined by the OpenAPI operation, and the parameters of FR-044.
- FR-011: Every operation method MUST return a typed object representing the PortOne V2 REST API response.
- FR-012: Every operation method MUST send an authenticated request to the PortOne V2 REST API without the caller handling access tokens.
- FR-013: Every synchronous operation method MUST block until the response is received or a timeout occurs.
- FR-014: WebhookVerifier MUST be constructible with webhookSecret.
- FR-015: WebhookVerifier.verify MUST accept body (raw string), msgId, msgSignature, and msgTimestamp.
- FR-016: WebhookVerifier.verify MUST return a typed object for a verified webhook whose type this library version knows.
- FR-017: WebhookVerifier.verify MUST return an UnrecognizedWebhook for a verified webhook whose type this library version does not know.
- FR-018: UnrecognizedWebhook MUST expose the decoded body.
- FR-019: The repository MUST contain a directory named samples.
- FR-020: The samples directory MUST contain one PHP sample for each server-side scenario in https://github.com/portone-io/portone-sample.
- FR-021: The samples MUST be in the same repository as the library.
- FR-022: The library MUST use only apiSecret and webhookSecret as configuration values.
- FR-023: The library MUST apply a connection timeout of 10 seconds to every HTTP request.
- FR-024: The library MUST apply a total timeout of 30 seconds to every HTTP request.
- FR-025: The library MUST NOT retry a failed HTTP request.
- FR-026: Every operation method MUST have an asynchronous counterpart that starts one request and returns a Future without waiting for the response.
- FR-027: Future waiting MUST return the same typed result or raise the same PortOneException as the corresponding synchronous operation.
- FR-028: WebhookSigner MUST be constructible with webhookSecret and MUST interpret it by the same rule as WebhookVerifier: an optional `whsec_` prefix is removed and the rest is Base64-decoded.
- FR-029: WebhookSigner.sign MUST accept msgId, timestamp (integer), and body (raw string) and MUST return the webhook-signature value `v1,<Base64 HMAC-SHA256 of {msgId}.{timestamp}.{body}>` (Standard Webhooks).
- FR-030: WebhookSigner.headers:
  - MUST accept body, optional msgId, and optional timestamp.
  - MUST return the webhook-id, webhook-signature, and webhook-timestamp headers.
  - MUST generate a missing msgId as `msg-` followed by a random UUID.
  - MUST use the current time for a missing timestamp.
- FR-031: RedirectResult:
  - fromQuery MUST accept the redirect query as an array.
  - fromQuery MUST return a RedirectResult with paymentId (required non-empty string) and code, message, pgCode, pgMessage (each a string or null when absent).
  - fromQuery MUST ignore extra query keys.
  - isFailure MUST return true if and only if code is not null.
- FR-032: BrowserPaymentRequest:
  - MUST require storeId, channelKey, paymentId, orderName, totalAmount (integer in minor units), and redirectUrl.
  - MUST accept customerId, payMethod, currency, forceRedirect, windowType (`pc`/`mobile` string map), and extra (a string-keyed array) as optional values.
  - redirectUrl MUST be an absolute `http://` or `https://` URL.
  - toArray MUST return the browser SDK `requestPayment` parameters with the documented key names.
  - toArray MUST omit unset optional values.
  - toArray MUST merge extra first so documented values win on key conflicts.
  - windowType and extra values MUST be passed through without validation.
- FR-033: Model\Payment MUST expose totalAmount, paidAmount, and cancelledAmount, each an integer or null, read from `amount.total`, `amount.paid`, and `amount.cancelled` of the lookup response. A null value means "no such information" (absent field or non-integer value); it MUST NOT be read as zero.
- FR-034: BrowserBillingKeyRequest:
  - MUST require storeId, channelKey, billingKeyMethod, issueId, issueName, and redirectUrl.
  - MUST accept customerId, displayAmount (integer in minor units), currency, forceRedirect, windowType, card, easyPay, and extra as optional values.
  - redirectUrl MUST follow the rule of FR-032.
  - toArray MUST return the browser SDK `requestIssueBillingKey` parameters with the documented key names.
  - toArray MUST place customerId under `customer.customerId`.
  - toArray MUST omit unset optional values.
  - toArray MUST merge extra first so documented values win on key conflicts.
  - billingKeyMethod, windowType, card, easyPay, and extra values MUST be passed through without validation.
- FR-035: BillingKeyRedirectResult:
  - fromQuery MUST accept the billing-key redirect query as an array.
  - fromQuery MUST return a BillingKeyRedirectResult with billingKey, code, message, pgCode, pgMessage (each a string or null when absent).
  - fromQuery MUST return billingKey as null when code is present. A failure query carries a billingKey that was never issued.
  - fromQuery MUST ignore extra query keys.
  - isFailure MUST return true if and only if code is not null.
- FR-036: BrowserPaymentRequest MUST accept easyPay as an optional string-keyed array, returned by toArray under the key `easyPay` and passed through without validation.
- FR-037: Model\Payment MUST expose receiptUrl, a string or null, read from `receiptUrl` of the lookup response. A null value means the response carries no receipt URL.
- FR-038: Every response model returned by an operation MUST expose `data`, the decoded response body as a string-keyed array, next to its typed properties. Reading `data` MUST NOT throw.
- FR-039: BrowserPaymentRequest MUST accept customerName as an optional string, returned by toArray under `customer.fullName` next to `customer.customerId` when both are set, or alone in `customer` when customerId is unset.
- FR-040: SubscriptionClient MUST expose the accessors customer, product, discount, invoice, and invoiceEmailTemplate, returning the clients in EL-029.
- FR-041: WebhookVerifier.verify MUST return a WebhookCustomer for a verified webhook of a Customer family type, a WebhookSubscription for a Subscription family type, and a WebhookInvoice for an Invoice family type (see External Systems, PortOne V2 subscription webhooks). Each exposes type, timestamp, and data; data exposes storeId and the identifiers of its family, and discountId on the Subscription family (null when absent).
- FR-042: An operation parameter whose OpenAPI description gives sending null a meaning (updateSubscription endDate) MUST accept EL-030, and the request body MUST then carry that field with the JSON value null.
- FR-043: An operation parameter passed as PHP null or not passed MUST be left out of the request.
- FR-044: createSubscriptionInvoiceEmailTemplate and its Async counterpart MUST also accept fromEmail (array), not declared by the OpenAPI document, and MUST send it as the request body field fromEmail.

## User Flows

- Flow 1, call an operation: construct PortOneClient (EL-001) with apiSecret -> read an accessor -> call an operation method with its named parameters -> receive a typed object or catch a PortOneException.
- Flow 2, use one client only: construct a client from EL-002 to EL-015, EL-022, EL-028, or EL-029 with apiSecret -> call an operation method -> receive a typed object or catch a PortOneException.
- Flow 3, verify a webhook: construct WebhookVerifier with webhookSecret -> call verify with the raw body, msgId, msgSignature, and msgTimestamp -> receive a typed webhook object or an UnrecognizedWebhook, or catch a WebhookVerificationException.
- Flow 6, sign a webhook for testing: construct WebhookSigner with webhookSecret -> call headers with the raw body -> send the body with the returned headers to a receiver that uses WebhookVerifier.
- Flow 4, install: run Composer to require cable8mm/portone-php -> use the library classes.
- Flow 5, call an operation asynchronously: construct a client -> call an Async operation method -> receive a Future -> wait for a typed object or catch a PortOneException.

## Error Conditions

- ERR-001: apiSecret is an empty string at client construction -> the constructor MUST throw InvalidArgumentException.
- ERR-002: webhookSecret is an empty string or not valid Base64 at WebhookVerifier construction -> the constructor MUST throw InvalidArgumentException.
- ERR-003: The PortOne V2 REST API returns an error response declared for the OpenAPI operation -> the operation MUST throw the corresponding PortOneException subtype.
- ERR-004: The PortOne V2 REST API returns an error response that is not defined for the operation -> the operation MUST throw the UnknownException type of that operation, a subtype of PortOneException.
- ERR-005: The PortOne V2 REST API returns a success response that this library version cannot decode -> the operation MUST throw UnrecognizedResponseException, a subtype of PortOneException, carrying the HTTP status and the raw response body.
- ERR-006: A network failure, connection timeout, or total timeout occurs -> the operation MUST throw TransportException, a subtype of PortOneException.
- ERR-007: Webhook signature verification fails -> WebhookVerifier.verify MUST throw WebhookVerificationException, a subtype of PortOneException.
- ERR-008: PortOneException MUST extend RuntimeException.
- ERR-009: Waiting on a Future after a transport, API, decode, or operation failure -> the Future MUST raise the corresponding PortOneException.
- ERR-010: webhookSecret is an empty string or not valid Base64 at WebhookSigner construction -> the constructor MUST throw InvalidArgumentException.
- ERR-011: Invalid browser payment value -> construction MUST throw InvalidArgumentException and no request is made, for each condition:
  - RedirectResult.fromQuery receives a missing, empty, or non-string paymentId.
  - BrowserPaymentRequest receives an empty redirectUrl.
  - BrowserPaymentRequest receives a redirectUrl that is not an absolute `http://` or `https://` URL.
- ERR-012: Invalid browser billing-key value -> construction MUST throw InvalidArgumentException and no request is made, for each condition:
  - BillingKeyRedirectResult.fromQuery receives a query without code and without a non-empty string billingKey.
  - BrowserBillingKeyRequest receives an empty issueId.
  - BrowserBillingKeyRequest receives an empty redirectUrl.
  - BrowserBillingKeyRequest receives a redirectUrl that is not an absolute `http://` or `https://` URL.

## Non-Goals

- PortOne V1 REST API support.
- Laravel or any other framework integration.
- Configuration values other than apiSecret and webhookSecret.

## Acceptance Criteria

- AC-001: Running Composer to require cable8mm/portone-php on PHP 8.2 succeeds. Verifies FR-001.
- AC-002: PortOneClient constructed with apiSecret exposes the eleven accessors of FR-003. Verifies FR-002, FR-003.
- AC-003: PaymentClient exposes the five accessors of FR-004. Verifies FR-004.
- AC-004: PlatformClient exposes the ten accessors of FR-005. Verifies FR-005.
- AC-005: B2bClient exposes the two accessors of FR-006. Verifies FR-006.
- AC-006: Each client in EL-002 to EL-015, EL-022, EL-028, and EL-029 constructs on its own with apiSecret. Verifies FR-007.
- AC-007: The set of public operation method names equals the set of OpenAPI operationIds, in camelCase. Verifies FR-008, FR-009.
- AC-008: For each operation, the named parameters and request body fields equal the OpenAPI contract. Each method also accepts the parameters of FR-044. Verifies FR-010.
- AC-009: An operation call against a mocked PortOne V2 REST API returns a typed object whose fields equal the mocked response. Verifies FR-011, FR-012, FR-013.
- AC-010: WebhookVerifier.verify with a valid signature and a known type returns the typed object for that type. Verifies FR-014, FR-015, FR-016.
- AC-011: WebhookVerifier.verify with a valid signature and an unknown type returns an UnrecognizedWebhook exposing the decoded body. Verifies FR-017, FR-018.
- AC-012: The samples directory exists in the repository and contains one PHP sample for each server-side scenario in portone-sample. Verifies FR-019, FR-020, FR-021.
- AC-013: A client constructed with any configuration value other than apiSecret is rejected, and WebhookVerifier constructed with any value other than webhookSecret is rejected. Verifies FR-022.
- AC-014: A request to an unresponsive host fails with TransportException after the timeouts of FR-023 and FR-024, with exactly one attempt. Verifies FR-023, FR-024, FR-025, ERR-006.
- AC-015: Every operation has a synchronous method and an asynchronous counterpart; the asynchronous counterpart returns EL-021 without waiting for the response. Verifies FR-026.
- AC-016: Constructing a client with an empty apiSecret throws InvalidArgumentException. Verifies ERR-001.
- AC-017: Constructing WebhookVerifier with an empty or invalid Base64 webhookSecret throws InvalidArgumentException. Verifies ERR-002.
- AC-018: A mocked error response defined for an operation throws that operation's exception type. Verifies ERR-003, ERR-008.
- AC-019: A mocked error response not defined for an operation throws that operation's UnknownException. Verifies ERR-004.
- AC-020: A mocked success response that cannot be decoded throws UnrecognizedResponseException with the HTTP status and raw body. Verifies ERR-005.
- AC-021: WebhookVerifier.verify with an invalid signature throws WebhookVerificationException. Verifies ERR-007.
- AC-022: Waiting on every representative asynchronous operation returns the same typed result or raises the same exception as its synchronous counterpart. Verifies FR-027, ERR-009.
- AC-023: WebhookSigner checks. Verifies FR-028, FR-029, FR-030, ERR-010.
  - Headers and body produced by WebhookSigner pass WebhookVerifier.verify for secrets with and without `whsec_`.
  - Changing the body, msgId, timestamp, or secret makes verification fail.
  - sign returns `v1,g0hM9SsE+OTPJTGt/tmIKtSyZlE3uFJELVlNIOLJ1OE=` for the Standard Webhooks official test vector.
  - An empty or invalid secret throws InvalidArgumentException.
- AC-024: RedirectResult.fromQuery with the documented redirect query shapes returns the matching typed values; a missing, empty, or non-string paymentId throws InvalidArgumentException; isFailure is true exactly when code is present. Verifies FR-031, ERR-011.
- AC-025: BrowserPaymentRequest with all required values returns toArray with the documented browser SDK key names; unset optional values are omitted; windowType is passed through; an empty or non-absolute-http(s) redirectUrl throws InvalidArgumentException. Verifies FR-032, ERR-011.
- AC-027: BrowserPaymentRequest with extra returns toArray with the extra keys added; documented values win on key conflicts; extra values are passed through without validation. Verifies FR-032.
- AC-026: Model\Payment exposes totalAmount, paidAmount, and cancelledAmount as integers matching the lookup response, and null when the field is absent or not an integer. Verifies FR-033.
- AC-028: BrowserBillingKeyRequest with all required values returns toArray with the documented browser SDK key names and customerId under `customer.customerId`; unset optional values are omitted; card, easyPay, windowType, and extra are passed through; an empty issueId or an empty or non-absolute-http(s) redirectUrl throws InvalidArgumentException. Verifies FR-034, ERR-012.
- AC-029: BillingKeyRedirectResult.fromQuery with the recorded live redirect query shapes returns the matching typed values; isFailure is true exactly when code is present; a failure query that carries billingKey returns billingKey null; a success query without billingKey throws InvalidArgumentException. Verifies FR-035, ERR-012.
- AC-030: BrowserPaymentRequest with easyPay returns toArray with the `easyPay` key holding the given array unchanged. Verifies FR-036.
- AC-031: Model\Payment exposes receiptUrl matching the lookup response, and null when it is absent. Verifies FR-037.
- AC-032: BrowserPaymentRequest with customerName returns toArray with `customer.fullName` holding the given name, next to `customer.customerId` when customerId is set; without customerName, `customer` carries no fullName. Verifies FR-039.
- AC-033: SubscriptionClient exposes the five accessors of FR-040. Verifies FR-040.
- AC-034: WebhookVerifier.verify with a valid signature and a recorded live body of each subscription webhook family returns WebhookCustomer, WebhookSubscription, or WebhookInvoice with type, timestamp, and data identifiers matching the body; a type outside the three families still returns UnrecognizedWebhook. Verifies FR-041, FR-017.
- AC-035: updateSubscription with endDate EL-030 sends a body whose endDate is null; with endDate not passed the body has no endDate; on a live subscription whose endDate was set, the call leaves the subscription without endDate. Verifies FR-042, FR-043.
- AC-036: createSubscriptionInvoiceEmailTemplate with fromEmail sends a body carrying fromEmail; on the live API a template created with fromEmail `{"type": "PORTONE"}` is returned with that fromEmail and is then deleted. Verifies FR-044.
