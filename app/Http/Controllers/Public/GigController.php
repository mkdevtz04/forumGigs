<?php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gig;
use App\Models\Location;
use Illuminate\Http\Request;

class GigController extends Controller
{
    /**
     * Browse / search page.
     * Results are ranked by the provider's composite score,
     * with the LOCATION factor re-evaluated live against the
     * searcher's chosen region (same district=1.0, same
     * region=0.6, different=0.2) so proximity is always
     * relative to THIS search, not a stored baseline.
     */
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $regions    = \Illuminate\Support\Facades\DB::table('locations')->distinct()->pluck('region');

        $query = Gig::with(['provider.user', 'category'])
            ->where('status', 'active');

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(fn($w) => $w->where('title', 'like', "%{$q}%")
                                      ->orWhere('description', 'like', "%{$q}%"));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn($w) => $w->where('slug', $request->string('category')));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->integer('max_price'));
        }

        $gigs = $query->get();

        // Re-rank with live location scoring if region filter present
        $searchRegion   = $request->string('region')->toString();
        $searchDistrict = $request->string('district')->toString();

        $gigs = $gigs->map(function ($gig) use ($searchRegion, $searchDistrict) {
            $p = $gig->provider;
            $u = $p->user;

            // live location factor
            $locScore = 0.6; // neutral when no region filter
            if ($searchRegion) {
                if ($searchDistrict && $u->district === $searchDistrict) {
                    $locScore = 1.0;
                } elseif ($u->region === $searchRegion) {
                    $locScore = 0.6;
                } else {
                    $locScore = 0.2;
                }
            }

            // effective score: swap stored location factor for live one
            $weights = \App\Models\RankingWeight::asArray();
            $wLoc    = $weights['location'] ?? 0.15;

            $effective = $p->composite_score
                       - ($p->score_location * $wLoc * 100)
                       + ($locScore * $wLoc * 100);

            $gig->live_location_score = $locScore;
            $gig->effective_score     = round($effective, 2);

            return $gig;
        })->sortByDesc('effective_score')->values();

        return view('public.gigs.index', compact('gigs', 'categories', 'regions'));
    }

    public function show(Gig $gig)
    {
        abort_unless($gig->status === 'active', 404);
        $gig->load(['provider.user', 'category']);

        // Recent ratings on this provider's completed orders
        $ratings = \App\Models\Rating::whereHas('order.gig',
                fn($q) => $q->where('provider_id', $gig->provider_id))
            ->with('order.client')
            ->latest()
            ->take(5)
            ->get();

        return view('public.gigs.show', compact('gig', 'ratings'));
    }
}
