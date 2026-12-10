# 2026-12-10 subscription-webhooks

- Task: T-073
- Boundary: PRODUCT_SPEC.md External Systems, PortOne V2 subscription webhooks
- Probe: `probes/2026-12-10-subscription-webhooks/probe.php` (scenario) and `receiver.php` (local receiver behind the ngrok endpoint registered as the V2 test webhook URL)
- Recorded result: `probes/2026-12-10-subscription-webhooks/observation.json`
- Sanitized bodies for regression tests: `tests/fixtures/subscription-webhook-payloads-sanitized.json`
- Observed at: 2026-12-10T05:21Z to 05:23Z, origin https://api.portone.io, test store, test channel

## Question

- Which subscription webhook types does PortOne deliver, and what are the exact top-level and `data` keys of each?
- Do they pass `WebhookVerifier` with the real webhook secret, like the other V2 webhooks?

## Scenario

- issueBillingKey (test channel group)
- createSubscriptionCustomer
- updateSubscriptionCustomer
- createSubscriptionProduct (RECURRING, 1 month, 1000 KRW)
- createSubscriptionDiscount (AMOUNT 100 KRW)
- createSubscription
- updateSubscription
- addSubscriptionDiscount, then removeSubscriptionDiscount
- chargeTestSubscription: `simulateFailure: false`, then `true`
- pauseSubscription, resumeSubscription, cancelSubscription
- revokeSubscriptionCustomerPaymentMethod
- archive the discount and the product

Every step succeeded. The final deleteBillingKey returned 409 `BILLING_KEY_ALREADY_DELETED`: revoking the customer's payment method had already deleted the billing key.

## Observation

- 15 webhooks were received. All 15 passed `WebhookVerifier::verify()` with the real webhook secret. Each arrived with Content-Type `application/json` and the `webhook-id`, `webhook-signature`, and `webhook-timestamp` headers.
- Top-level keys of every body: `type`, `timestamp`, `data`.
- `timestamp` is RFC 3339 UTC with microseconds, for example `2026-12-10T05:21:06.514328Z`.

| Type | Trigger | `data` keys |
|---|---|---|
| `Customer.Created` | createSubscriptionCustomer | `storeId`, `customerId` |
| `Customer.PaymentMethodRegistered` | createSubscriptionCustomer | `storeId`, `customerId` |
| `Customer.Updated` | updateSubscriptionCustomer | `storeId`, `customerId` |
| `Customer.PaymentMethodRevoked` | revokeSubscriptionCustomerPaymentMethod | `storeId`, `customerId` |
| `Subscription.Created` | createSubscription | `storeId`, `customerId`, `subscriptionId` |
| `Subscription.Activated` | createSubscription (first cycle paid) | `storeId`, `customerId`, `subscriptionId` |
| `Subscription.Updated` | updateSubscription | `storeId`, `customerId`, `subscriptionId` |
| `Subscription.DiscountAdded` | addSubscriptionDiscount | `storeId`, `customerId`, `subscriptionId`, `discountId` |
| `Subscription.DiscountRemoved` | removeSubscriptionDiscount | `storeId`, `customerId`, `subscriptionId`, `discountId` |
| `Subscription.Paused` | pauseSubscription | `storeId`, `customerId`, `subscriptionId` |
| `Subscription.Resumed` | resumeSubscription | `storeId`, `customerId`, `subscriptionId` |
| `Subscription.Ended` | cancelSubscription | `storeId`, `customerId`, `subscriptionId` |
| `Invoice.Paid` (x2) | createSubscription; chargeTestSubscription without failure | `storeId`, `customerId`, `subscriptionId`, `invoiceId` |
| `Invoice.PaymentFailed` | chargeTestSubscription with `simulateFailure: true` | `storeId`, `customerId`, `subscriptionId`, `invoiceId` |

- Every `data` value is a string.
- Every body carries `storeId`. The guide shows it only in its sample.
- `Subscription.DiscountAdded` and `Subscription.DiscountRemoved` also carry `discountId`, which the guide does not document.
- No duplicate deliveries happened in this run.
- Not observed in this run: `Subscription.Incomplete`, `Invoice.Canceled`, `Invoice.Regenerated`, `Invoice.PaymentRefunded`.
- After both test charges, getSubscriptionInvoices (default page) listed one PAID invoice and no FAILED one, so retrySubscriptionInvoice was not called.

## Decision for dependent tasks

- The family is decided by the `type` prefix: `Customer.`, `Subscription.`, `Invoice.`.
- Customer data: `customerId`, `storeId`.
- Subscription data: `subscriptionId`, `customerId`, `storeId`, and `discountId` when present (discount events only).
- Invoice data: `invoiceId`, `subscriptionId`, `customerId`, `storeId`.
- `timestamp` is decoded like the Transaction and BillingKey webhooks.
