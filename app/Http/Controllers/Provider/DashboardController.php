<?php
namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RankingWeight;
use App\Services\RankingService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = auth()->user()->providerProfile;

        $stats = [
            'earnings_month' => Order::whereHas('gig', fn($q) => $q->where('provider_id', $profile->id))
                ->where('status', 'completed')
                ->whereMonth('completed_at', now()->month)
                ->whereYear('completed_at', now()->year)
                ->sum('amount'),
            'active' => Order::whereHas('gig', fn($q) => $q->where('provider_id', $profile->id))
                ->whereIn('status', ['paid_escrow', 'delivered'])
                ->count(),
            'total_earned' => Order::whereHas('gig', fn($q) => $q->where('provider_id', $profile->id))
                ->where('status', 'completed')
                ->sum('amount'),
        ];

        $activeOrders = Order::with(['gig', 'client'])
            ->whereHas('gig', fn($q) => $q->where('provider_id', $profile->id))
            ->whereIn('status', ['paid_escrow', 'delivered'])
            ->latest()
            ->take(5)
            ->get();

        $weights = RankingWeight::asArray();

        return view('provider.dashboard', compact('profile', 'stats', 'activeOrders', 'weights'));
    }

    public function profile()
    {
        $profile = auth()->user()->providerProfile;
        return view('provider.profile', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'bio'      => 'nullable|string|max:1000',
            'region'   => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
        ]);

        auth()->user()->update([
            'region'   => $data['region'] ?? null,
            'district' => $data['district'] ?? null,
        ]);

        $profile = auth()->user()->providerProfile;
        $profile->update(['bio' => $data['bio'] ?? null]);

        // Location change may affect score
        app(RankingService::class)->recompute($profile->fresh());

        return back()->with('success', 'Profile updated.');
    }
}
