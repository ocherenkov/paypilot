<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ForceJsonResponse
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (BinaryFileResponse|StreamedResponse|JsonResponse) $next
     */
    public function handle(Request $request, Closure $next): BinaryFileResponse|StreamedResponse|JsonResponse
    {
        $request->headers->set('Accept', 'application/json');

        $response = $next($request);

        if ($response instanceof BinaryFileResponse || $response instanceof StreamedResponse) {
            return $response;
        }

        if ($response instanceof JsonResponse) {
            return $response;
        }

        if ($response instanceof Responsable) {
            return $response->toResponse($request);
        }

        $original = method_exists($response, 'getOriginalContent')
            ? $response->getOriginalContent()
            : $response->getContent();

        return new JsonResponse(
            is_array($original) ? $original : ['data' => $original],
            $response->getStatusCode(),
            array_merge($response->headers->all(), ['Content-Type' => 'application/json'])
        );
    }
}
