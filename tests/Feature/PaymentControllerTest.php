<?php

namespace Tests\Feature;

use App\Enums\PaymentStatusEnum;
use App\Jobs\ProcessPaymentWebhook;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    private const FAKE_PROVIDER = 'fakepay';

    private const FAKE_PROVIDER_SECRET = 'secret';

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
    }

    public function test_creates_payment_successfully(): void
    {
        $paymentData = $this->getValidPaymentData();

        $response = $this->postJson("/api/v1/payments/" . self::FAKE_PROVIDER, $paymentData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'amount',
                    'currency',
                    'status',
                    'payment_link'
                ],
                'success'
            ]);

        $this->assertDatabaseHas('payments', array_merge($paymentData, [
            'provider' => self::FAKE_PROVIDER
        ]));
    }

    public function test_returns_validation_error_for_invalid_data(): void
    {
        $invalidData = $this->getInvalidPaymentData();

        $response = $this->postJson("/api/v1/payments/" . self::FAKE_PROVIDER, $invalidData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount', 'currency']);
    }

    public function test_shows_payment(): void
    {
        $payment = $this->createTestPayment();

        $response = $this->getJson("/api/v1/payments/{$payment->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $payment->id,
                    'amount' => 75.00,
                    'currency' => 'EUR',
                    'status' => PaymentStatusEnum::PENDING->value,
                    'payment_link' => 'https://fakepay.com/pay/123'
                ]
            ]);
    }

    public function test_processes_webhook_successfully(): void
    {
        $webhookData = $this->getValidWebhookData();
        $signature = $this->generateWebhookSignature($webhookData);

        $response = $this->postJsonWithWebhookHeaders($webhookData, $signature);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertWebhookJobWasPushed($webhookData);
    }

    public function test_returns_error_for_invalid_webhook_signature(): void
    {
        $webhookData = $this->getValidWebhookData();

        $response = $this->postJsonWithWebhookHeaders($webhookData, 'invalid_signature');

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'INVALID_WEBHOOK_SIGNATURE'
                ]
            ]);
    }

    private function getValidPaymentData(): array
    {
        return [
            'amount' => 100.50,
            'currency' => 'USD'
        ];
    }

    private function getInvalidPaymentData(): array
    {
        return [
            'amount' => -10,
            'currency' => 'INVALID'
        ];
    }

    private function getValidWebhookData(): array
    {
        return [
            'payment_id' => 'fake_123',
            'event' => 'payment_succeeded'
        ];
    }

    private function createTestPayment(): Payment
    {
        return Payment::create([
            'amount' => 75.00,
            'currency' => 'EUR',
            'status' => PaymentStatusEnum::PENDING,
            'provider' => self::FAKE_PROVIDER,
            'provider_payment_id' => 'fakepay_123',
            'redirect_url' => 'https://fakepay.com/pay/123'
        ]);
    }

    private function generateWebhookSignature(array $data): string
    {
        $payload = json_encode($data);
        return hash_hmac('sha256', $payload, self::FAKE_PROVIDER_SECRET);
    }

    private function postJsonWithWebhookHeaders(array $data, string $signature): TestResponse
    {
        return $this->withHeaders([
            'X-Signature' => $signature,
            'Content-Type' => 'application/json'
        ])->postJson("/api/v1/payments/" . self::FAKE_PROVIDER . "/webhook", $data);
    }

    private function assertWebhookJobWasPushed(array $expectedData): void
    {
        Queue::assertPushed(ProcessPaymentWebhook::class, function ($job) use ($expectedData) {
            return $job->payload['provider'] === self::FAKE_PROVIDER &&
                $job->payload['payment_id'] === $expectedData['payment_id'] &&
                $job->payload['event'] === $expectedData['event'];
        });
    }
}
