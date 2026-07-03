<?php
namespace App\Services;

use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * PalmPesa payment aggregator (Eagle Star Technology).
 * One API for all Tanzanian mobile money networks —
 * M-Pesa, Tigo Pesa, Airtel Money, HaloPesa.
 *
 * Docs: https://documentation.palmpesa.co.tz/
 */
class PalmPesaService
{
    private string $baseUrl;
    private string $token;
    private int    $userId;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.palmpesa.base_url'), '/');
        $this->token   = config('services.palmpesa.api_token');
        $this->userId  = (int) config('services.palmpesa.user_id');
    }

    /**
     * Initiate a USSD push payment to the buyer's phone.
     * Returns the PalmPesa order_id used for tracking.
     *
     * Endpoint: POST /api/palmpesa/initiate
     */
    public function initiate(Order $order, string $phone): string
    {
        $client = $order->client;

        // PalmPesa wants TZ format without '+': 07XXXXXXXX or 255XXXXXXXXX
        $phone = $this->normalizePhone($phone);

        $response = Http::withToken($this->token)
            ->acceptJson()
            ->post("{$this->baseUrl}/api/palmpesa/initiate", [
                'name'           => $client->name,
                'email'          => $client->email,
                'phone'          => $phone,
                'amount'         => (int) $order->amount,
                'transaction_id' => 'KH-' . $order->id . '-' . now()->timestamp,
                'address'        => $client->region ?? 'Tanzania',
                'postcode'       => '00000',
                'callback_url'   => route('callbacks.palmpesa'),
            ]);

        if ($response->failed()) {
            Log::error('PalmPesa initiate failed', [
                'order' => $order->id,
                'body'  => $response->body(),
            ]);
            throw new \RuntimeException('Payment could not be initiated. Please try again.');
        }

        $palmpesaOrderId = $response->json('order_id');

        if (!$palmpesaOrderId) {
            Log::error('PalmPesa initiate missing order_id', ['body' => $response->body()]);
            throw new \RuntimeException('Payment gateway returned an unexpected response.');
        }

        // Record the pending transaction — reference is our idempotency key
        Transaction::create([
            'order_id'  => $order->id,
            'msisdn'    => $phone,
            'reference' => $palmpesaOrderId,
            'amount'    => $order->amount,
            'status'    => 'pending',
            'type'      => 'payment',
        ]);

        return $palmpesaOrderId;
    }

    /**
     * Handle the async webhook from PalmPesa.
     * Payload: { "order_id": "PALMPESA...", "payment_status": "COMPLETED|PENDING|FAILED" }
     * Idempotent — repeated callbacks with the same terminal status are ignored.
     */
    public function handleCallback(array $payload): void
    {
        $reference = $payload['order_id']       ?? null;
        $status    = strtoupper($payload['payment_status'] ?? '');

        if (!$reference || !in_array($status, ['COMPLETED', 'FAILED', 'PENDING'])) {
            Log::warning('PalmPesa callback malformed', $payload);
            return;
        }

        $transaction = Transaction::where('reference', $reference)->first();
        if (!$transaction) {
            Log::warning('PalmPesa callback: unknown reference', ['reference' => $reference]);
            return;
        }

        // Idempotency: only act while still pending
        if ($transaction->status !== 'pending') return;
        if ($status === 'PENDING') return; // not final yet

        $transaction->update([
            'status'           => $status === 'COMPLETED' ? 'success' : 'failed',
            'channel'          => $payload['channel'] ?? null,
            'callback_payload' => $payload,
        ]);

        if ($status === 'COMPLETED') {
            $transaction->order->update(['status' => 'paid_escrow']);
        }
    }

    /**
     * Poll order status — fallback when the webhook is delayed.
     * Endpoint: POST /api/order-status
     */
    public function checkStatus(string $palmpesaOrderId): string
    {
        $response = Http::withToken($this->token)
            ->acceptJson()
            ->post("{$this->baseUrl}/api/order-status", [
                'order_id' => $palmpesaOrderId,
            ]);

        if ($response->failed()) return 'PENDING';

        $status = strtoupper($response->json('data.0.payment_status', 'PENDING'));

        // Sync local state if webhook was missed
        if (in_array($status, ['COMPLETED', 'FAILED'])) {
            $this->handleCallback([
                'order_id'       => $palmpesaOrderId,
                'payment_status' => $status,
                'channel'        => $response->json('data.0.channel'),
            ]);
        }

        return $status;
    }

    /** 0744000000 / +255744000000 / 255744000000 → PalmPesa accepted format */
    private function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0'))    return '255' . substr($phone, 1);
        if (str_starts_with($phone, '255'))  return $phone;
        return '255' . $phone;
    }
}
