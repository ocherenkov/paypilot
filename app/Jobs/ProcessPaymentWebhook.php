<?php

namespace App\Jobs;

use App\Services\Payment\PaymentService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class ProcessPaymentWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public function __construct(public array $payload)
    {
    }

    public function handle(PaymentService $service): void
    {
        $provider = $this->getProvider();
        if (!$provider) {
            return;
        }

        $service->updateFromWebhook($this->payload);
    }

    private function getProvider(): ?string
    {
        return $this->payload['provider'] ?? null;
    }

}
