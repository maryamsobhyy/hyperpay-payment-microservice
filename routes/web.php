<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'service' => 'payment-service',
        'status' => 'ok',
    ]);
});

Route::get('/payment', [PaymentController::class, 'showPaymentPage'])->name('payment.show');
Route::match(['get', 'post'], '/payment/result', [PaymentController::class, 'paymentResult'])->name('payment.result');
