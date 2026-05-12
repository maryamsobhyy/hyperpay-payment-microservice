## External Laravel Client Example

Use `X-API-KEY` to call the payment service from any project.

```php
use Illuminate\Support\Facades\Http;

$response = Http::baseUrl('https://payments.example.com')
    ->withHeaders([
        'X-API-KEY' => env('PAYMENT_SERVICE_API_KEY'),
        'Accept' => 'application/json',
    ])
    ->post('/api/payments/create', [
        'user_reference' => 'user-445',
        'amount' => 249.99,
        'currency' => 'SAR',
        'payment_mode' => 'visa',
        'description' => 'annual-plan',
        'metadata' => [
            'source' => 'main-app',
            'order_ref' => 'ORD-2026-0001',
        ],
    ]);

if ($response->successful()) {
    $payment = $response->json('data');
}
```

## Mobile App Request Example

```bash
curl --request POST 'https://payments.example.com/api/payments/create' \
  --header 'Content-Type: application/json' \
  --header 'X-API-KEY: your-project-api-key' \
  --data-raw '{
    "user_reference": "mobile-user-22",
    "amount": 59.50,
    "currency": "SAR",
    "payment_mode": "mada",
    "description": "app-subscription"
  }'
```

