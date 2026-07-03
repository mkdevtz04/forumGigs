<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Transaction;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['gig.provider.user', 'client'])
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['gig.provider.user', 'client', 'transactions', 'messages.sender', 'rating', 'payout']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Resolve a disputed order:
     *   resolution=complete → release to provider (payout created)
     *   resolution=refund   → mark refunded (manual refund via PalmPesa dashboard)
     */
    public function resolve(Request $request, Order $order)
    {
        abort_unless($order->status === 'disputed', 403, 'Only disputed orders can be resolved.');

        $data = $request->validate(['resolution' => 'required|in:complete,refund']);

        if ($data['resolution'] === 'complete') {
            $order->update(['status' => 'completed', 'completed_at' => now()]);
            // OrderObserver updates provider stats + score

            Payout::firstOrCreate(
                ['order_id' => $order->id],
                ['provider_id' => $order->gig->provider_id, 'amount' => $order->amount, 'status' => 'pending']
            );

            return back()->with('success', 'Dispute resolved in provider\'s favour — payout queued.');
        }

        $order->update(['status' => 'refunded']);

        Transaction::create([
            'order_id'  => $order->id,
            'msisdn'    => $order->client->phone,
            'reference' => 'REFUND-' . $order->id . '-' . now()->timestamp,
            'amount'    => $order->amount,
            'type'      => 'refund',
            'status'    => 'pending', // processed manually in PalmPesa dashboard
        ]);

        return back()->with('success', 'Dispute resolved in client\'s favour — process the refund in your PalmPesa dashboard.');
    }
}
