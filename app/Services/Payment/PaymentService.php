<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGateway;
use App\DTO\CreatePaymentDTO;
use App\Enums\PaymentStatusEnum;
use App\Models\Payment;

final readonly class PaymentService
{
    public function __construct(private PaymentGateway $gateway)
    {
    }

    public function handle(CreatePaymentDTO $dto, string $provider): Payment
    {
        // TODO: added provider resolver
        $result = $this->gateway->initPayment($dto->amount, $dto->currency);

        return Payment::query()->create([
            'amount' => $dto->amount,
            'currency' => $dto->currency,
            'status' => $result['initial_status'] ?? PaymentStatusEnum::PENDING,
            'provider' => $provider,
            'provider_payment_id' => $result['payment_id'],
            'redirect_url' => $result['redirect_url'],
            'payload' => $result['payload'] ?? [],
        ]);
    }

    public function updateFromWebhook(array $payload): ?Payment
    {
        $paymentId = $payload['payment_id'];
        $provider = $payload['provider'];
        $payment = $this->findPayment($provider, $paymentId);

        if (!$payment) {
            return null;
        }

        $status = $this->mapIncomingStatus(
            $payload['status'] ?? null
        ) ?? $payment->status;


        $fields = [
            'status' => $status,
            'payload' => $payment->payload,
        ];

        $payment->forceFill($fields)->save();

        cache()->forget("payment:$payment->id");

        return $payment->refresh();
    }

    private function findPayment(string $provider, string $paymentId): ?Payment
    {
        return Payment::byProvider($provider)
            ->where('provider_payment_id', $paymentId)
            ->first();
    }

    private function mapIncomingStatus(?string $status): PaymentStatusEnum
    {
        $status = $status ? strtolower($status) : null;

        return match ($status) {
            'succeeded', 'success', 'paid' => PaymentStatusEnum::SUCCEEDED,
            'failed', 'error' => PaymentStatusEnum::FAILED,
            'canceled', 'cancelled' => PaymentStatusEnum::CANCELED,
            default => PaymentStatusEnum::PENDING,
        };
    }
}
