<?php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\User;

class ProviderController extends Controller
{
    public function show(User $user)
    {
        abort_unless($user->role === 'provider' && $user->is_active, 404);

        $profile = $user->providerProfile()->with([
            'gigs' => fn($q) => $q->where('status', 'active')->with('category'),
        ])->firstOrFail();

        $ratings = \App\Models\Rating::whereHas('order.gig',
                fn($q) => $q->where('provider_id', $profile->id))
            ->with('order.client')
            ->latest()
            ->take(10)
            ->get();

        // Factor breakdown for the transparency panel
        $weights = \App\Models\RankingWeight::asArray();

        return view('public.providers.show', compact('user', 'profile', 'ratings', 'weights'));
    }
}
