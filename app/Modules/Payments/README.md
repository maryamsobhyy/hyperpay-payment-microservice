## Payments Module

Reusable payment microservice module designed for multi-project integrations.

### Core Concepts
- Project-level authentication via `X-API-KEY`.
- Provider abstraction using `PaymentGatewayInterface`.
- HyperPay implementation in `Services/HyperPayService.php`.
- Payment + transaction audit logs for every request/response.
- Async webhook processing and callback delivery with retries.

### Endpoints
- `POST /api/payments/create`
- `GET /api/payments/{id}`
- `GET /api/payments/{id}/status`
- `POST /api/webhooks/hyperpay`
- `POST /api/subscriptions`
- `GET /api/subscriptions/{id}`
- `POST /api/subscriptions/{id}/renew`

