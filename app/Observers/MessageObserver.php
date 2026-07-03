<?php
namespace App\Observers;

use App\Models\Message;
use App\Models\Order;
use App\Services\RankingService;

class MessageObserver
{
    public function __construct(private RankingService $ranking) {}

    public function created(Message $message): void
    {
        $order    = $message->order;
        $provider = $order->gig->provider;

        // Check if this is the provider replying
        if ($message->sender_id === $provider->user_id) {
            // Count orders where provider has replied vs total
            $totalOrders    = Order::whereHas('gig', fn($q) => $q->where('provider_id', $provider->id))->count();
            $repliedOrders  = Order::whereHas('gig', fn($q) => $q->where('provider_id', $provider->id))
                ->whereHas('messages', fn($q) => $q->where('sender_id', $provider->user_id))
                ->count();

            $responseRate = $totalOrders > 0
                ? round(($repliedOrders / $totalOrders) * 100, 2)
                : 0;

            $provider->update(['response_rate' => $responseRate]);
            $this->ranking->recompute($provider->fresh());
        }
    }
}
