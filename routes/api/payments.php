<?php

use App\Http\Controllers\Api\PaymentCallbackController;
use App\Http\Controllers\Api\PaymentController;
use App\Modules\Payments\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('payments')
    ->middleware(['throttle:api'])
    ->group(function (): void {
        Route::post('create', [PaymentController::class, 'create']);
        Route::get('{id}', [PaymentController::class, 'show']);
        Route::get('{id}/status', [PaymentController::class, 'status']);
    });

Route::prefix('subscriptions')
    ->middleware(['throttle:api'])
    ->group(function (): void {
        Route::post('/', [SubscriptionController::class, 'store']);
        Route::get('{id}', [SubscriptionController::class, 'show']);
        Route::post('{id}/renew', [SubscriptionController::class, 'renew']);
    });

Route::post('payment/callback', PaymentCallbackController::class)
    ->middleware('throttle:api');

