<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'        => User::count(),
            'providers'    => User::where('role', 'provider')->count(),
            'clients'      => User::where('role', 'client')->count(),
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'revenue'      => Transaction::where('status', 'success')->where('type', 'payment')->sum('amount'),
            'disputes'     => Order::where('status', 'disputed')->count(),
        ];

        $recentOrders = Order::with(['gig.provider.user', 'client'])->latest()->take(8)->get();
        $disputes     = Order::with(['gig.provider.user', 'client'])->where('status', 'disputed')->latest()->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'disputes'));
    }
}
