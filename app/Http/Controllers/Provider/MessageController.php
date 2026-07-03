<?php
namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Order;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $profileId = auth()->user()->providerProfile->id;

        $orders = Order::with(['client', 'messages' => fn($q) => $q->latest()->limit(1)])
            ->whereHas('gig', fn($q) => $q->where('provider_id', $profileId))
            ->whereHas('messages')
            ->latest()
            ->get();

        return view('provider.messages', compact('orders'));
    }

    public function store(Request $request, Order $order)
    {
        abort_unless($order->gig->provider_id === auth()->user()->providerProfile->id, 403);

        $data = $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'order_id'  => $order->id,
            'sender_id' => auth()->id(),
            'body'      => $data['body'],
        ]);
        // MessageObserver updates response_rate + recomputes score

        return back()->with('success', 'Reply sent.');
    }
}
