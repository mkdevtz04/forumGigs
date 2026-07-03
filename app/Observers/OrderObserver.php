<?php
namespace App\Observers;

use App\Models\Order;
use App\Services\BeemService;
use App\Services\RankingService;

class OrderObserver
{
    public function __construct(
        private RankingService $ranking,
        private BeemService    $sms,
    ) {}

    public function updated(Order $order): void
    {
        if (!$order->wasChanged('status')) return;

        $provider = $order->gig->provider;
        $client   = $order->client;

        match($order->status) {

            // Payment landed in escrow → tell both parties
            'paid_escrow' => (function () use ($order, $provider, $client) {
                $this->sms->send($provider->user->phone,
                    "KaziHub: New paid order #{$order->id} — \"{$order->gig->title}\" from {$client->name}. " .
                    "TZS " . number_format($order->amount) . " is in escrow. Log in to start working.");
                $this->sms->send($client->phone,
                    "KaziHub: Payment received for order #{$order->id}. " .
                    "TZS " . number_format($order->amount) . " is held safely until you confirm delivery.");
            })(),

            // Provider delivered → nudge client to confirm
            'delivered' => $this->sms->send($client->phone,
                "KaziHub: {$provider->user->name} marked order #{$order->id} as delivered. " .
                "Review the work and confirm to release payment."),

            // Client confirmed → provider paid + score updated
            'completed' => (function () use ($order, $provider) {
                $this->sms->send($provider->user->phone,
                    "KaziHub: Order #{$order->id} confirmed! TZS " . number_format($order->amount) .
                    " payout is queued. Great work.");

                // ── provider metrics + score recompute ──
                $provider->increment('completed_jobs');

                $avgRating = Order::whereHas('gig', fn($q) => $q->where('provider_id', $provider->id))
                    ->join('ratings', 'orders.id', '=', 'ratings.order_id')
                    ->avg('ratings.stars');

                $provider->update(['avg_rating' => round($avgRating ?? 0, 2)]);
                $this->ranking->recompute($provider->fresh());
            })(),

            // Dispute opened → warn provider
            'disputed' => $this->sms->send($provider->user->phone,
                "KaziHub: Order #{$order->id} has been disputed by the client. " .
                "An admin will review — check your messages."),

            default => null,
        };
    }
}
