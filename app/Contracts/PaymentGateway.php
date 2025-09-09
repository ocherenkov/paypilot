<?php

namespace App\Contracts;


interface PaymentGateway
{
    public function initPayment(float $amount, string $currency): array;
}
