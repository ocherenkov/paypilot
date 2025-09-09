<?php

namespace App\Http\Middleware;

use App\Contracts\WebhookSignatureVerifier;
use App\Exceptions\WebhookSignatureException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyWebhookSignature
{
    public function __construct(
        private readonly WebhookSignatureVerifier $signatureVerifier
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Signature');

        try {
            $this->signatureVerifier->verify($payload, $signature);
        } catch (WebhookSignatureException $e) {
            return $e->render();
        }

        return $next($request);
    }
}
