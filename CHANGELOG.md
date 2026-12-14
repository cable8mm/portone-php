# Release Notes

## v0.12.0 - 2026-12-14

### What's Changed

* feat: send fromEmail when creating invoice email templates (T-076) by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/86

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.11.0...v0.12.0

## v0.11.0 - 2026-12-14

New `ExplicitNull::value()` sends a request field as JSON `null` (FR-042). `updateSubscription` and `updateSubscriptionAsync` accept it for `endDate`, which makes the subscription open-ended again:

```php
$client->subscription->updateSubscription($subscriptionId, endDate: ExplicitNull::value());
```
A PHP `null` or an omitted parameter is still left out of the request (FR-043), so existing calls behave as before. A live E2E check cleared the endDate of a test-store subscription.

No breaking changes.

### What's Changed

* feat: send explicit null request values with ExplicitNull (T-075) by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/85

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.10.0...v0.11.0

## v0.10.0 - 2026-12-10

`WebhookVerifier::verify()` now returns typed PortOne subscription webhooks (webhook version `2024-04-25`), chosen by type prefix (FR-041):

- `WebhookCustomer` for `Customer.*`: `customerId`, `storeId`.
- `WebhookSubscription` for `Subscription.*`: `subscriptionId`, `customerId`, `storeId`, and `discountId` (only on discount events, otherwise null).
- `WebhookInvoice` for `Invoice.*`: `invoiceId`, `subscriptionId`, `customerId`, `storeId`.

The fields come from webhooks PortOne delivered to a test store, and a live E2E check verified each family. `Transaction.*` and `BillingKey.*` results are unchanged, and other types still return `UnrecognizedWebhook`.

No breaking changes.

### What's Changed

* docs: add subscription webhook spec and tasks T-073, T-074 by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/82
* test: observe the subscription webhooks at the live boundary and close T-073 by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/83
* feat: return typed subscription webhooks and close T-074 by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/84

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.9.0...v0.10.0

## v0.9.0 - 2026-12-09

`PortOneClient::$subscription` adds the PortOne subscription API: `SubscriptionClient` with the `customer`, `product`, `discount`, `invoice`, and `invoiceEmailTemplate` sub-clients, 49 operations with sync and Async methods (FR-040). The OpenAPI snapshot is refreshed to 196 operations.

Fixed: an operation called without request body fields sent `[]`, which PortOne rejects with 400 `INVALID_REQUEST`; it now sends `{}`. List operations such as `getPayments()` with no arguments now succeed.

No breaking changes.

### What's Changed

* docs: align the authoritative documents with the repl skills by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/76
* docs: plan the subscription operations from OpenAPI drift by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/77
* test: observe the subscription operations at the live boundary and close T-070 by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/78
* feat: add the subscription operations and refresh the OpenAPI snapshot by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/79
* docs: add T-072 for operations called without request body fields by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/80
* fix: send an empty request body as an empty JSON object by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/81

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.8.0...v0.9.0

## v0.8.0 - 2026-11-17

`BrowserPaymentRequest` accepts an optional `customerName` and sends it as `customer.fullName` (FR-039). KCP's receipt lookup asks for the buyer name, so apps no longer need to pass `customer` through `extra`.

No breaking changes. The new argument is the last named parameter.

### What's Changed

* feat: add the buyer name to browser payment values by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/72

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.7.1...v0.8.0

## v0.7.1 - 2026-11-11

Every response model now exposes `data` (FR-038), and five decoders now follow the PortOne OpenAPI definition.

**Changed public types**

- `PlatformContract::$settlementCycle`: string → array
- `PlatformPartner::$type`: string → array
- `GetAllPaymentEventsByCursorResponse::$items`: `PaymentEvent` → `PaymentEventWithCursor` (`paymentEvent`, `cursor`)
- `GetB2bTaxInvoicesResponse::$items`: `B2bTaxInvoice` → `B2bTaxInvoiceSummary`

### What's Changed

* docs: require the response body on every response model by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/69
* fix: set the response body as data on every response model by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/70

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.7.0...v0.7.1

## v0.7.0 - 2026-11-10

### What's Changed

* docs(spec): add billing-key browser values, easy-pay field, and receipt URL by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/66
* test: record the live billing-key issuance redirect and close T-066 by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/67
* feat: add browser billing-key values, easy-pay values, and payment receipt URL by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/68

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.6.0...v0.7.0

## v0.6.0 - 2026-10-16

### What's Changed

* test: replay live-captured redirect queries and close T-063 by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/61
* feat: add extra escape hatch to browser payment-request values by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/62
* feat: add browser round-trip sample and plain-PHP web flow recipe by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/63
* docs: close T-064 (verified in #62) by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/64

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.5.0...v0.6.0

## v0.5.0 - 2026-10-16

### What's Changed

* feat: add browser redirect result and payment-request values by [@replworks-bot](https://github.com/replworks-bot) in https://github.com/cable8mm/portone-php/pull/60

### New Contributors

* [@replworks-bot](https://github.com/replworks-bot) made their first contribution in https://github.com/cable8mm/portone-php/pull/60

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.4.1...v0.5.0

## v0.4.1 - 2026-10-15

### What's Changed

* feat: add WebhookSigner for testing and local webhook checks by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/59

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.4.0...v0.4.1

## v0.4.0 - 2026-10-13

### What's Changed

* fix: update guzzlehttp/guzzle version constraint to ^7.8.2 || ^8.0 by [@sington2014-commits](https://github.com/sington2014-commits) in https://github.com/cable8mm/portone-php/pull/58
* docs: update README to include missing API documentation link by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/56

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.3.2...v0.4.0

## v0.3.2 - 2026-10-13

### What's Changed

* chore(comment): enhance model documentation and add constructor descriptions by [@sington2014-commits](https://github.com/sington2014-commits) in https://github.com/cable8mm/portone-php/pull/57

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.3.1...v0.3.2

## v0.3.1 - 2026-10-13

### What's Changed

* feat: add GitHub Pages deployment workflow and update documentation generation by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/55

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.3.0...v0.3.1

## v0.3.0 - 2026-10-12

### What's Changed

* fix: implement end-to-end payment lifecycle verification and update related configurations by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/41
* feat: enhance E2E testing configuration and improve query parameter normalization by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/42
* feat: implement billing key lifecycle management with E2E verification and related models by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/43
* test: add payment schedule lifecycle probe and related test fixtures by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/44
* test: add partial cancellation and refund paths with E2E probe and unit tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/45
* test: add duplicate request and timeout recovery behavior with E2E probe and unit tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/46
* feat: implement webhook transaction and billing key handling with typed structures and tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/47
* feat: add PaymentMethod model and related tests for payment method and status handling by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/48
* test: add decoder robustness tests for various input scenarios by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/49
* test: add corresponding test file by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/50
* docs: add guide and tests for asynchronous and long-running process behavior by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/51
* feat: enhance security by preventing secret exposure in debug output and serialization by [@sington2014-commits](https://github.com/sington2014-commits) in https://github.com/cable8mm/portone-php/pull/52
* feat: implement OpenAPI drift detection workflow and related functionality by [@sington2014-commits](https://github.com/sington2014-commits) in https://github.com/cable8mm/portone-php/pull/53
* fix: remove useless tasks and correct task completion indicators in TASKS.md by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/54

### New Contributors

* [@sington2014-commits](https://github.com/sington2014-commits) made their first contribution in https://github.com/cable8mm/portone-php/pull/52

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.2.0...v0.3.0

## v0.2.0 - 2026-10-12

### What's Changed

* docs: add MIT License and update README with license badge by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/39
* refactor: update namespaces from Response to Model in tests and fixtures by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/40

**Full Changelog**: https://github.com/cable8mm/portone-php/compare/v0.1.0...v0.2.0

## v0.1.0 - 2026-10-11

### What's Changed

* chore: add CI workflow, update project structure, and configure PHPUnit by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/1
* docs: add reference contract probe tool for jvm sdk by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/2
* feat: implement webhook capture and boundary observation tools by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/3
* test: add undecodable success observation to boundary probe and mark T-003 as complete by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/4
* feat: implement PaymentClient and related exceptions, add synchronous and asynchronous payment retrieval by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/5
* feat: implement client hierarchy with abstract base class and specific clients by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/6
* feat: add PaymentScheduleClient and PromotionClient with new operations by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/7
* feat: implement IdentityVerificationClient with operations for identity verification and responses by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/8
* feat: implement PG-specific operations in PgSpecificClient and add related response classes by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/9
* feat: implement authentication operations in AuthClient with login and refresh token methods, add response classes and tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/10
* feat: add reconciliation operations in ReconciliationClient with synchronous and asynchronous methods, implement response classes and tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/11
* feat: Add new operations for account and company clients by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/12
* feat: implement platform bulk and payout operations in clients, add response classes and tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/13
* feat: implement platform partner and transfer operations in PartnerClient and TransferClient by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/14
* feat: implement platform policy operations in PolicyClient, add response classes and tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/15
* feat: add b2b tax invoice operations by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/16
* feat: implement B2B counterparty operations and responses, add tests and observation recording by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/17
* feat: implement webhook verification system with typed results and tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/18
* feat: add PHP server sample implementation with webhook handling and tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/19
* feat: update webhook verification to include timestamp and signature handling by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/20
* feat: create README and add webhook capture functionality with request validation and logging by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/21
* feat: add response schema probing tools and fix all things by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/22
* feat: add OpenAPI metadata and new client response classes by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/23
* feat: enhance OpenAPI contract probing and PaymentScheduleClient by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/24
* feat: implement OpenAPI response schema inventory and corresponding tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/25
* feat: common checkout and payment session schema completion by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/26
* feat: implement async handling for identity verification and payment reconciliation probes by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/27
* feat: enhance B2B response models and add async operations for counterparties and tax invoices by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/28
* feat: enhance response models with additional fields and validation methods by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/29
* feat: enhance error handling by adding error type to exceptions and implementing tests by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/30
* feat: add tests for synchronous and asynchronous operation parity by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/31
* test: add OpenAPI matrix probe for API operation validation by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/32
* refactor: PaymentClient to use callOperation methods and update response handling by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/33
* docs: update README and sample documentation to reflect OpenAPI client operations by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/34
* ci: enhance CI workflow by adding Composer validation and OpenAPI checks by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/35
* refactor: remove reference and response schema probe scripts as they are no longer needed by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/36
* refactor: TransferClient method signatures to use more specific types by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/37
* ci: update CI workflow to use actions/checkout@v7 and add update-changelog workflow by [@cable8mm](https://github.com/cable8mm) in https://github.com/cable8mm/portone-php/pull/38

### New Contributors

* [@cable8mm](https://github.com/cable8mm) made their first contribution in https://github.com/cable8mm/portone-php/pull/1

**Full Changelog**: https://github.com/cable8mm/portone-php/commits/v0.1.0
