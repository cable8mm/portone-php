# 2026-12-14 invoice email template fromEmail

- Task: T-076. Recorded from the laravel-portone T-065 probe (`probes/2026-12-14-invoice-email-template/` in that repository).
- Status: current.

## Observed

1. `POST /invoice-email-templates` with the OpenAPI body (name, senders.koKr, events [PAID]): 400 `INVALID_REQUEST`, "missing required field \"fromEmail\"" at the end of the body.
2. A top-level `fromEmail` string: 400 "expected '{'"; `{}`: 400 "expected '\"'"; `{"type": "X"}`: 400 "illegal value of discriminator field \"type\"".
3. `{"type": "PORTONE"}`: 200 with `invoiceEmailTemplate` carrying `fromEmail` `{"type": "PORTONE"}` and `isActive` false.
4. `type` DEFAULT, CUSTOM, STORE, NO_REPLY, NOREPLY, PORTONE_DEFAULT, CUSTOM_DOMAIN, MERCHANT, SYSTEM, Default, and Custom: refused like step 2.
5. The live OpenAPI document (read 2026-12-14) declares no `fromEmail` in any schema.

## Not observed

- Other `type` values and their fields; `fromEmail` on update.
