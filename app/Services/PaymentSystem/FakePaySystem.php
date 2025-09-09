<?php

namespace App\Services\PaymentSystem;

use App\Contracts\{PaymentGateway, WebhookSignatureVerifier};
use App\Exceptions\WebhookSignatureException;

final readonly class FakePaySystem implements PaymentGateway, WebhookSignatureVerifier
{
    public function __construct(private string $secret)
    {
    }

    public function initPayment(float $amount, string $currency): array
    {
        $paymentId = str()->uuid();
        $redirectUrl = url('/fakepay/checkout/' . $paymentId);

        return [
            'payment_id' => $paymentId,
            'redirect_url' => $redirectUrl,
            'payload' => [
                'request_id' => (string)str()->uuid(),
                'amount' => $amount,
                'currency' => $currency,
            ],
            'initial_status' => 'pending',
        ];
    }

    public function verify(string $payload, string $signature): void
    {
        $calc = hash_hmac('sha256', $payload, $this->secret);
        throw_unless(hash_equals($calc, $signature), new WebhookSignatureException());
    }
}
