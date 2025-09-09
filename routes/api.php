<?php

use App\Http\Controllers\API\V1\PaymentController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {
    // Payments
    Route::prefix('payments')->group(function () {
        Route::post('/', [PaymentController::class, 'createPayment']);
        Route::post('/callback', [PaymentController::class, 'paymentCallback']);
        Route::get('/{paymentId}', [PaymentController::class, 'getPayment']);
    });
});

