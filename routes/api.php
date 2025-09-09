<?php

use App\Http\Controllers\API\V1\PaymentController;
use App\Http\Middleware\VerifyWebhookSignature;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {
    // Payments
    Route::prefix('payments')->group(function () {
        Route::post('/{provider}', [PaymentController::class, 'store']);
        Route::get('/{payment}', [PaymentController::class, 'show']);
        Route::post('/{provider}/webhook', [PaymentController::class, 'webhook'])->middleware(
            VerifyWebhookSignature::class
        );
    });
});

