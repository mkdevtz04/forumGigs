<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Beem Africa SMS (https://docs.beem.africa/sms)
 * Basic Auth: base64(api_key:secret_key)
 */
class BeemService
{
    private const ENDPOINT = 'https://apisms.beem.africa/v1/send';

    /**
     * Send an SMS. Never throws — an SMS failure must never
     * break an order flow, so errors are logged and swallowed.
     */
    public function send(string $phone, string $message): bool
    {
        $apiKey = config('services.beem.api_key');
        $secret = config('services.beem.secret_key');

        if (!$apiKey || !$secret) {
            Log::info('Beem not configured — SMS skipped', ['to' => $phone]);
            return false;
        }

        try {
            $response = Http::withBasicAuth($apiKey, $secret)
                ->acceptJson()
                ->post(self::ENDPOINT, [
                    'source_addr'   => config('services.beem.sender_id', 'KAZIHUB'),
                    'schedule_time' => '',
                    'encoding'      => 0,
                    'message'       => $message,
                    'recipients'    => [
                        ['recipient_id' => 1, 'dest_addr' => $this->normalize($phone)],
                    ],
                ]);

            if ($response->failed()) {
                Log::warning('Beem SMS failed', ['to' => $phone, 'body' => $response->body()]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Beem SMS exception', ['to' => $phone, 'error' => $e->getMessage()]);
            return false;
        }
    }

    /** +255744000000 / 0744000000 → 255744000000 */
    private function normalize(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) return '255' . substr($phone, 1);
        return $phone;
    }
}
