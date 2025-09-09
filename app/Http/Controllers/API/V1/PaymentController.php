<?php

namespace App\Http\Controllers\API\V1;

use App\DTO\CreatePaymentDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Payment\CreatePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Jobs\ProcessPaymentWebhook;
use App\Models\Payment;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $service,
    ) {
    }

    public function store(CreatePaymentRequest $request, string $provider): PaymentResource
    {
        // TODO: added provider resolver + validation/throttling by user
        $payment = $this->service->handle(CreatePaymentDTO::fromRequest($request), $provider);

        return new PaymentResource($payment);
    }

    public function show(Payment $payment): PaymentResource
    {
        $cacheKey = "payment:$payment->id";
        return cache()->remember($cacheKey, now()->addSeconds(10), function () use ($payment) {
            return new PaymentResource($payment);
        });
    }


    public function webhook(
        Request $request,
        string $provider
    ): JsonResponse {
        $data = $request->all();
        $data['provider'] = $provider;

        dispatch(new ProcessPaymentWebhook($data))->onQueue('webhooks');

        return response()->json(['success' => true]);
    }
}
