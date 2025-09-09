<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Throwable;

class WebhookSignatureException extends Exception
{
    public function __construct(
        string $message = 'Invalid webhook signature',
        int $code = 401,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => 'INVALID_WEBHOOK_SIGNATURE',
                'message' => $this->getMessage(),
                'details' => 'The webhook signature verification failed. Please check your webhook secret configuration.'
            ]
        ], $this->getCode());
    }
}
