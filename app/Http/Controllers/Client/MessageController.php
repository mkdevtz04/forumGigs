<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Order;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $orders = Order::with(['gig.provider.user', 'messages' => fn($q) => $q->latest()->limit(1)])
            ->where('client_id', auth()->id())
            ->whereHas('messages')
            ->latest()
            ->get();

        return view('client.messages', compact('orders'));
    }

    public function store(Request $request, Order $order)
    {
        abort_unless($order->client_id === auth()->id(), 403);

        $data = $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'order_id'  => $order->id,
            'sender_id' => auth()->id(),
            'body'      => $data['body'],
        ]);

        return back()->with('success', 'Message sent.');
    }
}
