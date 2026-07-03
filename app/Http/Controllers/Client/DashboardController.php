<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $stats = [
            'active'    => Order::where('client_id', $userId)->whereIn('status', ['paid_escrow','delivered'])->count(),
            'completed' => Order::where('client_id', $userId)->where('status', 'completed')->count(),
            'spent'     => Order::where('client_id', $userId)->where('status', 'completed')->sum('amount'),
        ];

        $recentOrders = Order::with(['gig.provider.user'])
            ->where('client_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('client.dashboard', compact('stats', 'recentOrders'));
    }
}
