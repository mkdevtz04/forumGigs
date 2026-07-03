<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PalmPesaService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PalmPesaService $palmpesa) {}

    /** Payment page — phone number + push button */
    public function show(Order $order)
    {
        abort_unless($order->client_id === auth()->id(), 403);

        if ($order->status !== 'pending_payment') {
            return redirect()->route('client.orders.show', $order);
        }

        $order->load('gig.provider.user');
        $pendingTx = $order->transactions()->where('status', 'pending')->latest()->first();

        return view('client.pay', compact('order', 'pendingTx'));
    }

    /** Trigger the USSD push via PalmPesa */
    public function initiate(Request $request, Order $order)
    {
        abort_unless($order->client_id === auth()->id(), 403);
        abort_unless($order->status === 'pending_payment', 403);

        $data = $request->validate([
            'phone' => ['required', 'regex:/^(\+?255|0)[67][0-9]{8}$/'],
        ], [
            'phone.regex' => 'Enter a valid Tanzanian mobile number, e.g. 0744 000 000.',
        ]);

        try {
            $this->palmpesa->initiate($order, $data['phone']);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Check your phone — enter your PIN to complete payment.');
    }

    /** AJAX poll from the pay page while waiting for the webhook */
    public function status(Order $order)
    {
        abort_unless($order->client_id === auth()->id(), 403);

        $tx = $order->transactions()->latest()->first();

        // If still pending locally, ask PalmPesa directly (webhook fallback)
        if ($tx && $tx->status === 'pending') {
            $this->palmpesa->checkStatus($tx->reference);
            $tx->refresh();
        }

        return response()->json([
            'order_status' => $order->fresh()->status,
            'tx_status'    => $tx?->status ?? 'none',
        ]);
    }

    /** PalmPesa webhook (api route, no CSRF, no auth) */
    public function callback(Request $request)
    {
        $this->palmpesa->handleCallback($request->all());
        return response()->json(['status' => 'ok']); // 200 within 10s per PalmPesa docs
    }
}
