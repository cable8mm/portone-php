# 2026-12-10 subscription-auth

- Task: T-070
- Boundary: PRODUCT_SPEC.md External Systems, PortOne V2 REST API subscription operations
- Probe: `probes/2026-12-10-subscription-auth/probe.php`
- Recorded result: `probes/2026-12-10-subscription-auth/observation.json`
- Observed at: 2026-12-09T18:57:05Z, origin https://api.portone.io, test store API Secret

## Question

- The official OpenAPI document declares no `security` on any subscription operation.
- Does the live API require the `Authorization: PortOne {apiSecret}` header on the subscription operations, and do they answer at the default origin?

## Observation

| Category | Operation | With authentication | Without authentication |
|---|---|---|---|
| subscription.subscription | `GET /subscriptions` (getSubscriptions) | 200, keys `items`, `page` | 401 `UNAUTHORIZED` |
| subscription.customer | `GET /customers` (getSubscriptionCustomers) | 200, keys `items`, `page` | 401 `UNAUTHORIZED` |
| subscription.product | `GET /products` (getSubscriptionProducts) | 200, keys `items`, `page` | 401 `UNAUTHORIZED` |
| subscription.discount | `GET /discounts` (getSubscriptionDiscounts) | 200, keys `items`, `page` | 401 `UNAUTHORIZED` |
| subscription.invoice | `GET /invoices` (getSubscriptionInvoicesAll) | 200, keys `items`, `page` | 401 `UNAUTHORIZED` |
| subscription.invoiceEmailTemplate | `GET /invoice-email-templates` (getSubscriptionInvoiceEmailTemplates) | 200, keys `items`, `page` | 401 `UNAUTHORIZED` |

- Every unauthenticated request was rejected with HTTP 401 and error type `UNAUTHORIZED` (no message).
- Every authenticated request succeeded at https://api.portone.io with the same `PortOne {apiSecret}` scheme as the other operations.
- Success bodies were reduced to their top-level keys; no store data was recorded.

## Decision for dependent tasks

- Every subscription Operation Definition requires authentication (the default of ARCHITECTURE.md), despite the missing `security` declaration in the OpenAPI document.
- The subscription operations use the default origin https://api.portone.io.
