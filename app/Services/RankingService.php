<?php
namespace App\Services;

use App\Models\ProviderProfile;
use App\Models\RankingWeight;
use App\Models\Gig;

class RankingService
{
    /**
     * Recompute the composite_score for one provider.
     * Called by observers whenever relevant data changes.
     */
    public function recompute(ProviderProfile $profile): void
    {
        $w = $this->weights();

        $scores = [
            'score_jobs'     => $this->scoreJobs($profile),
            'score_rating'   => $this->scoreRating($profile),
            'score_response' => $this->scoreResponse($profile),
            'score_location' => $this->scoreLocation($profile),
            'score_price'    => $this->scorePrice($profile),
        ];

        $composite = round(
            ($scores['score_jobs']     * $w['jobs'])     +
            ($scores['score_rating']   * $w['rating'])   +
            ($scores['score_response'] * $w['response']) +
            ($scores['score_location'] * $w['location']) +
            ($scores['score_price']    * $w['price']),
            4
        );

        $profile->update(array_merge($scores, [
            'composite_score' => round($composite * 100, 2),
        ]));
    }

    /**
     * Recompute ALL providers — used when admin updates weights.
     */
    public function recomputeAll(): void
    {
        ProviderProfile::chunk(100, function ($chunk) {
            $chunk->each(fn($p) => $this->recompute($p));
        });
    }

    // ── Factor normalisation (all return 0.000 – 1.000) ──────

    /** Jobs: min(completed_jobs / 50, 1) */
    private function scoreJobs(ProviderProfile $p): float
    {
        return min($p->completed_jobs / 50, 1.0);
    }

    /** Rating: avg_rating / 5 */
    private function scoreRating(ProviderProfile $p): float
    {
        return $p->avg_rating > 0 ? round($p->avg_rating / 5.0, 3) : 0.0;
    }

    /** Response rate: response_rate% / 100 */
    private function scoreResponse(ProviderProfile $p): float
    {
        return round($p->response_rate / 100.0, 3);
    }

    /**
     * Location: compare provider region/district with the search
     * context. Since this runs outside a search request we use
     * a mid-tier score as baseline; search results layer the
     * actual proximity on top when filtering.
     *
     * Full scoring (used in GigController search):
     *   same district → 1.0
     *   same region   → 0.6
     *   different     → 0.2
     */
    private function scoreLocation(ProviderProfile $p): float
    {
        // Baseline — search controller overrides per query
        return 0.6;
    }

    /**
     * Price fit: how close is the provider's median gig price
     * to the category median?
     * score = 1 - |provider_price - category_median| / category_median
     * Clamped to [0, 1].
     */
    private function scorePrice(ProviderProfile $p): float
    {
        $gig = $p->gigs()->where('status', 'active')->first();
        if (!$gig) return 0.5; // neutral if no gigs yet

        // Category median from active gigs in same category
        $median = Gig::where('category_id', $gig->category_id)
                     ->where('status', 'active')
                     ->avg('price');

        if (!$median || $median == 0) return 0.5;

        $score = 1 - (abs($gig->price - $median) / $median);
        return (float) max(0, min(1, round($score, 3)));
    }

    /** Load weights from DB (falls back to proposal defaults) */
    private function weights(): array
    {
        $db = RankingWeight::asArray();

        return [
            'jobs'     => $db['jobs']     ?? 0.30,
            'rating'   => $db['rating']   ?? 0.25,
            'response' => $db['response'] ?? 0.20,
            'location' => $db['location'] ?? 0.15,
            'price'    => $db['price']    ?? 0.10,
        ];
    }
}
