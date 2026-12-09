# 2026-12-10 subscription-list-decoding

- Task: T-071
- Boundary: PRODUCT_SPEC.md External Systems, PortOne V2 REST API subscription operations
- Probes:
  - `probes/2026-12-10-subscription-list-decoding/probe.php`, recorded in `probes/2026-12-10-subscription-list-decoding/observation.json`
  - `tools/portone_openapi_matrix_probe.php`, recorded in `tests/fixtures/portone-v2-openapi-matrix-observations.json`
- Origin: https://api.portone.io, test store API Secret

## Question

- Do the subscription clients decode live responses, synchronously and asynchronously?
- Does every subscription operation reach the live boundary and fail only with a classified PortOneException when called without arguments?

## Observation: list decoding

- Every subscription list operation with a page argument (`getSubscriptions`, `getSubscriptionCustomers`, `getSubscriptionProducts`, `getSubscriptionDiscounts`, `getSubscriptionInvoicesAll`, `getSubscriptionInvoiceEmailTemplates`), and `getSubscriptionInvoiceStats` with storeId, returned its typed response model.
- The Async counterpart of each returned the same result.
- The test store holds no subscription data; every list had 0 items.

## Observation: full matrix (196 operations, no arguments)

- All 196 operations were observed; no operation was missing and none failed locally.
- The 49 subscription operations all ended in a classified PortOneException:
  - 23 operations with a path id: 405 UnknownException (the empty id leaves a path the API does not route).
  - 14 operations: 400 InvalidRequestException `INVALID_REQUEST` (create operations without required fields; list operations, see below).
  - 6 operations: 404 UnknownException (`SUBSCRIPTION_NOT_FOUND`, `SUBSCRIPTION_CUSTOMER_NOT_FOUND`, or no type).
  - 6 lookups (`getSubscription`, `getSubscriptionCustomer`, `getSubscriptionProduct`, `getSubscriptionDiscount`, `getSubscriptionInvoice`, `getSubscriptionInvoiceEmailTemplate`): an empty id turns the path into the collection path (for example `GET /subscriptions/`), the API answers with the list body (`items`, `page`), and the library raises UnrecognizedResponseException. With a non-existent id, `getSubscription` answers 404 `SUBSCRIPTION_NOT_FOUND` (checked for that operation only).

## Finding outside T-071

- A list operation called with no fields sends `requestBody=[]` (a JSON array) and the API rejects it with 400 `INVALID_REQUEST`. The same call without the query parameter succeeds (2026-12-10-subscription-auth).
- The previous matrix recorded the same 400 for `getPayments`, `getBillingKeyInfos`, `getPaymentSchedules`, `getCashReceipts`, and `getPlatformPartners`, so the behavior predates T-071.

## Decision for dependent tasks

- The subscription response models decode the live list shape.
- The empty `requestBody` behavior needs its own fix; T-071 does not change the shared request encoding.
