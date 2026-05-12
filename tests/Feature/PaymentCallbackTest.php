<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\PaymentCallbackController;
use App\Jobs\HandlePaymentCallbackJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PaymentCallbackTest extends TestCase
{
    public function test_callback_requires_api_key(): void
    {
        $controller = app(PaymentCallbackController::class);
        $request = Request::create('/api/payment/callback', 'POST', [
            'payment_id' => 1,
            'status' => 'success',
            'user_reference' => 'tenant_5',
        ]);

        $response = $controller($request);

        $this->assertSame(403, $response->status());
    }

    public function test_callback_dispatches_job_when_authorized(): void
    {
        Queue::fake();

        config()->set('services.payment.api_key', 'secret');

        $controller = app(PaymentCallbackController::class);
        $request = Request::create('/api/payment/callback', 'POST', [
            'payment_id' => 1,
            'status' => 'success',
            'user_reference' => 'tenant_5_user_8',
        ]);
        $request->headers->set('X-API-KEY', 'secret');

        $response = $controller($request);

        $this->assertSame(202, $response->status());

        Queue::assertPushed(HandlePaymentCallbackJob::class);
    }
}

