<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function show(Order $order)
    {
        abort_unless($order->client_id === auth()->id(), 403);
        abort_unless($order->status === 'completed', 403, 'You can only rate completed orders.');

        if ($order->rating) {
            return redirect()->route('client.orders.show', $order)
                ->with('error', 'You already rated this order.');
        }

        $order->load('gig.provider.user');
        return view('client.rate', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        abort_unless($order->client_id === auth()->id(), 403);
        abort_unless($order->status === 'completed', 403);
        abort_if((bool) $order->rating, 403, 'Already rated.');

        $data = $request->validate([
            'stars'   => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Rating::create([
            'order_id' => $order->id,
            'stars'    => $data['stars'],
            'comment'  => $data['comment'] ?? null,
        ]);
        // RatingObserver updates avg_rating + recomputes provider score

        return redirect()->route('client.orders.show', $order)
            ->with('success', 'Thanks! Your rating updates the provider\'s public score.');
    }
}
