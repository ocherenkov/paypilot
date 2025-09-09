<?php

namespace App\Providers;

use App\Contracts\PaymentGateway;
use App\Contracts\WebhookSignatureVerifier;
use App\Services\PaymentSystem\FakePaySystem;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(FakePaySystem::class, fn() => new FakePaySystem(config('services.fakepay.secret')));
        $this->app->alias(FakePaySystem::class, PaymentGateway::class);
        $this->app->alias(FakePaySystem::class, WebhookSignatureVerifier::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
