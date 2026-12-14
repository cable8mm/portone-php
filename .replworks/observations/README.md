# Observations

- [2026-12-10-subscription-auth](2026-12-10-subscription-auth.md): subscription operations require `PortOne {apiSecret}` authentication (401 `UNAUTHORIZED` without it) and answer at https://api.portone.io. Current. Used by T-071.
- [2026-12-10-subscription-list-decoding](2026-12-10-subscription-list-decoding.md): subscription list models decode live responses sync and async; the full 196-operation matrix ends in classified failures; a list call with no fields sent `requestBody=[]` and got 400 (fixed by T-072). Current.
- [2026-12-10-empty-request-body](2026-12-10-empty-request-body.md): the API rejects an empty request body sent as `[]` and accepts `{}`; leaving `requestBody` out fails on `GET /payments`. Current. Used by T-072.
- [2026-12-10-subscription-webhooks](2026-12-10-subscription-webhooks.md): 14 subscription webhook types received live and verified with the real secret, with `data` keys per family (`storeId` always; `discountId` on discount events). Current. Used by T-073, T-074.
- [2026-12-14-invoice-email-template-from-email](2026-12-14-invoice-email-template-from-email.md): createSubscriptionInvoiceEmailTemplate requires a top-level `fromEmail` object the OpenAPI document does not declare; `{"type": "PORTONE"}` is accepted. Current.
