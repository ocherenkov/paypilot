<?php

namespace App\DTO;


use App\Http\Requests\API\V1\Payment\CreatePaymentRequest;

readonly class CreatePaymentDTO
{
    public function __construct(
        public float $amount,
        public string $currency,
    ) {
    }

    public static function fromRequest(CreatePaymentRequest $request): self
    {
        return new self(
            amount: $request->validated('amount'),
            currency: $request->validated('currency'),
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            amount: $data['amount'],
            currency: $data['currency'],
        );
    }

    public function toArray(): array
    {
        return [
            'amount' => $this->amount,
            'currency' => $this->currency,
        ];
    }
}
