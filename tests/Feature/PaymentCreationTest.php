<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\PaymentController;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Mockery\MockInterface;
use Tests\TestCase;

class PaymentCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_payment_with_idempotency_key(): void
    {
        $this->mock(PaymentService::class, function (MockInterface $mock) {
            $mock->shouldReceive('createPayment')
                ->once()
                ->andReturn([
                    'success' => true,
                    'status_code' => 201,
                    'data' => [
                        'data' => [
                            'id' => 10,
                            'status' => 'pending',
                        ],
                    ],
                ]);
        });

        $payload = [
            'tenant_id' => 5,
            'amount' => 100,
            'currency' => 'SAR',
            'payment_mode' => 'visa',
            'idempotency_key' => 'idem-123',
        ];

        $controller = app(PaymentController::class);

        $firstResponse = $controller->create(Request::create('/api/payments/create', 'POST', $payload));
        $this->assertSame(201, $firstResponse->status());
        $this->assertSame('idem-123', $firstResponse->getData(true)['local_payment']['idempotency_key']);

        $secondResponse = $controller->create(Request::create('/api/payments/create', 'POST', $payload));
        $this->assertSame(200, $secondResponse->status());
        $this->assertTrue($secondResponse->getData(true)['idempotent_replay']);
    }
}

