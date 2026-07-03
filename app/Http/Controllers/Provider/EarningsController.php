<?php
namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payout;

class EarningsController extends Controller
{
    public function index()
    {
        $profileId = auth()->user()->providerProfile->id;

        $summary = [
            'in_escrow' => Order::whereHas('gig', fn($q) => $q->where('provider_id', $profileId))
                ->whereIn('status', ['paid_escrow', 'delivered'])
                ->sum('amount'),
            'pending_payout' => Payout::where('provider_id', $profileId)->where('status', 'pending')->sum('amount'),
            'total_paid'     => Payout::where('provider_id', $profileId)->where('status', 'sent')->sum('amount'),
        ];

        $payouts = Payout::where('provider_id', $profileId)->latest()->paginate(15);

        return view('provider.earnings', compact('summary', 'payouts'));
    }
}
