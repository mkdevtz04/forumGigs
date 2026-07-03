<?php
namespace App\Observers;

use App\Models\Rating;
use App\Services\RankingService;

class RatingObserver
{
    public function __construct(private RankingService $ranking) {}

    public function created(Rating $rating): void
    {
        $provider = $rating->order->gig->provider;

        $avgRating = \App\Models\Order::whereHas('gig', fn($q) => $q->where('provider_id', $provider->id))
            ->join('ratings', 'orders.id', '=', 'ratings.order_id')
            ->avg('ratings.stars');

        $provider->update(['avg_rating' => round($avgRating ?? 0, 2)]);
        $this->ranking->recompute($provider->fresh());
    }
}
