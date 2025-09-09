<?php

namespace App\Contracts;

interface WebhookSignatureVerifier
{
    public function verify(string $payload, string $signature): void;
}
