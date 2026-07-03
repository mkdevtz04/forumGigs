<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Gig;
use App\Models\Order;
use App\Models\Payout;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['gig.provider.user', 'rating'])
            ->where('client_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('client.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['gig.provider.user', 'transactions', 'messages.sender', 'rating']);
        return view('client.orders.show', compact('order'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'gig_id'       => 'required|exists:gigs,id',
            'requirements' => 'nullable|string|max:2000',
        ]);

        $gig = Gig::where('status', 'active')->findOrFail($data['gig_id']);

        // Prevent ordering your own gig
        abort_if($gig->provider->user_id === auth()->id(), 403);

        $order = Order::create([
            'gig_id'       => $gig->id,
            'client_id'    => auth()->id(),
            'amount'       => $gig->price,
            'requirements' => $data['requirements'] ?? null,
            'status'       => 'pending_payment',
        ]);

        return redirect()->route('client.orders.pay', $order)
            ->with('success', 'Order created — complete payment to notify the provider.');
    }

    /** Client confirms delivery → escrow released, payout created */
    public function confirm(Order $order)
    {
        $this->authorizeOrder($order);
        abort_unless($order->status === 'delivered', 403, 'Order is not awaiting confirmation.');

        $order->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);
        // OrderObserver increments provider jobs + recomputes score

        Payout::create([
            'order_id'    => $order->id,
            'provider_id' => $order->gig->provider_id,
            'amount'      => $order->amount,
            'status'      => 'pending',
        ]);

        return redirect()->route('client.orders.rate', $order)
            ->with('success', 'Delivery confirmed! Payment released to provider. Please leave a rating.');
    }

    public function dispute(Order $order)
    {
        $this->authorizeOrder($order);
        abort_unless(in_array($order->status, ['paid_escrow','delivered']), 403);

        $order->update(['status' => 'disputed']);

        return back()->with('success', 'Dispute opened. An admin will review your order.');
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->client_id === auth()->id(), 403);
    }
}
