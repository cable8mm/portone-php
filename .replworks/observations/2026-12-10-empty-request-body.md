# 2026-12-10 empty-request-body

- Task: T-072
- Boundary: PortOne V2 REST API, https://api.portone.io, test store API Secret
- Probes:
  - `probes/2026-12-10-empty-request-body/probe.php`, recorded in `probes/2026-12-10-empty-request-body/observation.json`
  - `tools/portone_openapi_matrix_probe.php`, recorded in `tests/fixtures/portone-v2-openapi-matrix-observations.json`

## Question

- How does the live API answer each empty request body shape?

## Observation: empty body shapes

| Request | `[]` | `{}` | No `requestBody` |
|---|---|---|---|
| `GET /subscriptions` (requestBody query) | 400 `INVALID_REQUEST` | 200 | 200 |
| `GET /payments` (requestBody query) | 400 `INVALID_REQUEST` | 200 | 400 `INVALID_REQUEST` |
| `PATCH /customers/{non-existent}` (JSON body) | 400 `INVALID_REQUEST` | 404 `SUBSCRIPTION_CUSTOMER_NOT_FOUND` | not sent |
| `POST /subscriptions/{non-existent}/charge-test` (JSON body) | 400 `INVALID_REQUEST` | 404 `SUBSCRIPTION_NOT_FOUND` | not sent |

- `[]` is rejected everywhere.
- Leaving out `requestBody` is not safe: `GET /payments` rejects it.
- `{}` is accepted everywhere; the JSON body requests then fail only on the non-existent id.

## Decision

- An empty request body is sent as `{}`, both as the `requestBody` query value and as a JSON body.

## Observation: matrix after the change (196 operations, no arguments)

- 196 of 196 observed, none missing, no local failure; success 1 -> 15.
- 28 operations that returned 400 `INVALID_REQUEST` with `[]` now return:
  - success: `getPayments`, `getAllPaymentsByCursor`, `getAllPaymentEventsByCursor`, `getBillingKeyInfos`, `getCashReceipts`, `getPaymentSchedules`, `revokePaymentSchedules`, and the 7 subscription list operations;
  - a feature error: 403 `PLATFORM_NOT_ENABLED` (11 platform list operations), 403 `B2B_NOT_ENABLED` (`getB2bCounterparties`, `getB2bTaxInvoices`), 403 `FORBIDDEN` (`getIdentityVerifications`);
  - 406 without a type: `downloadB2bTaxInvoicesSheet`, `downloadPlatformTransferSheet`.
- `revokePaymentSchedules` with `{}` revoked nothing: the store's only revoked schedules date from 2026-10-12.
- Every remaining 400 `INVALID_REQUEST` belongs to an operation that declares a required path, query, or body field, except three that still answer 400 with `{}`: `connectBulkPartnerCounterparty`, `disconnectBulkPartnerCounterparty` (body has only an optional `filter`), and `updatePlatformSetting` (all fields optional). They answered 400 to `[]` before as well; with `{}` the API rejects the empty selection or update itself, and the store has no platform feature enabled. A non-empty body was not sent, because these operations change platform data.
