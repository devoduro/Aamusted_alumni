<?php

namespace App\Services;

use App\Support\Phone;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/** Thin wrapper over Speso's API: SMS and Collections (mobile money prompts). Mirrors drezwel_app. */
class SpesoClient
{
    public const NETWORKS = ['MTN' => 'MTN Mobile Money', 'VOD' => 'Telecel (Vodafone) Cash', 'ATL' => 'AirtelTigo Money'];

    public function __construct(private readonly string $baseUrl, private readonly ?string $apiKey) {}

    public static function make(): self
    {
        return new self(rtrim((string) config('services.speso.base_url'), '/'), config('services.speso.api_key'));
    }

    public static function configured(): bool
    {
        return filled(config('services.speso.api_key'));
    }

    /** Send one SMS. Returns ['success' => bool, 'message' => string]. Never throws. */
    public function sendSms(string $phone, string $message, ?string $senderId = null): array
    {
        $phone = Phone::clean($phone) ?? $phone;
        if (! $this->apiKey) {
            Log::warning('SMS not sent: SPESO_API_KEY missing');

            return ['success' => false, 'message' => 'Speso API key is not configured (SPESO_API_KEY).'];
        }

        try {
            $response = Http::withToken($this->apiKey)->acceptJson()->timeout(15)->post($this->baseUrl . '/messages/send', [
                'sender_id' => $senderId ?: config('services.speso_sms.sender_id'),
                'phone' => $phone,
                'message' => $message,
            ]);
            $body = $response->json() ?? [];
            $ok = $response->successful() && ($body['success'] ?? true) !== false;
            if (! $ok) {
                Log::error('Speso SMS failed', ['status' => $response->status(), 'body' => $response->body()]);
            }

            return ['success' => $ok, 'message' => $body['message'] ?? $body['error'] ?? ($ok ? 'Submitted' : 'SMS sending failed'), 'response' => $body];
        } catch (\Throwable $e) {
            Log::error('Speso SMS exception', ['error' => $e->getMessage()]);

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /** Ask the member's handset to approve a payment. Throws on failure. */
    public function requestCollection(string $orderId, string $mobile, string $network, float $amount, ?string $description = null): array
    {
        $callback = config('services.speso.callback_url');
        // Speso only accepts a public HTTPS callback; on localhost we rely on status polling instead.
        if (! $callback || ! str_starts_with($callback, 'https://')) {
            $callback = null;
        }

        return $this->handle($this->client()->post($this->baseUrl . '/collections', array_filter([
            'order_id' => $orderId, 'mobile' => $mobile, 'network' => $network, 'amount' => $amount,
            'description' => $description, 'callback_url' => $callback,
        ], fn ($v) => ! is_null($v))));
    }

    /** Status of a collection by our order_id or Speso's reference. */
    public function getCollection(string $reference): array
    {
        return $this->handle($this->client()->get($this->baseUrl . '/collections/' . rawurlencode($reference)));
    }

    private function client()
    {
        if (! $this->apiKey) {
            throw new RuntimeException('Speso API key is not configured. Set SPESO_API_KEY in .env.');
        }

        return Http::withToken($this->apiKey)->acceptJson()->timeout(8);
    }

    private function handle(Response $response): array
    {
        $body = $response->json() ?? [];
        if ($response->failed() || ($body['success'] ?? true) === false) {
            Log::error('Speso API request failed', ['status' => $response->status(), 'body' => $response->body()]);

            throw new RuntimeException($body['message'] ?? $body['error'] ?? 'Speso API request failed.');
        }

        return $body;
    }
}
