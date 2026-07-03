<?php
namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $profileId = auth()->user()->providerProfile->id;

        $orders = Order::with(['gig', 'client'])
            ->whereHas('gig', fn($q) => $q->where('provider_id', $profileId))
            ->where('status', '!=', 'pending_payment') // only funded orders
            ->latest()
            ->paginate(10);

        return view('provider.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['gig', 'client', 'messages.sender', 'rating']);
        return view('provider.orders.show', compact('order'));
    }

    /** Provider marks work as delivered */
    public function deliver(Order $order)
    {
        $this->authorizeOrder($order);
        abort_unless($order->status === 'paid_escrow', 403, 'Only paid orders can be delivered.');

        $order->update([
            'status'       => 'delivered',
            'delivered_at' => now(),
        ]);

        return back()->with('success', 'Marked as delivered — the client has been asked to confirm.');
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->gig->provider_id === auth()->user()->providerProfile->id, 403);
    }
}
