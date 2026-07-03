@extends('layouts.app')
@section('title', 'My orders — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-4">My orders</h2>

  <div class="card">
    <div class="table-responsive">
      <table class="table card-table">
        <thead><tr><th>#</th><th>Gig</th><th>Provider</th><th>Amount</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
          @forelse($orders as $order)
            <tr>
              <td class="text-secondary">#{{ $order->id }}</td>
              <td>{{ Str::limit($order->gig->title, 35) }}</td>
              <td>{{ $order->gig->provider->user->name }}</td>
              <td>TZS {{ number_format($order->amount) }}</td>
              <td>@include('client.orders._status', ['status' => $order->status])</td>
              <td class="text-secondary">{{ $order->created_at->format('d M Y') }}</td>
              <td class="d-flex gap-1">
                <a href="{{ route('client.orders.show', $order) }}" class="btn btn-sm">Open</a>
                @if($order->status === 'pending_payment')
                  <a href="{{ route('client.orders.pay', $order) }}" class="btn btn-sm btn-teal">Pay</a>
                @elseif($order->status === 'completed' && !$order->rating)
                  <a href="{{ route('client.orders.rate', $order) }}" class="btn btn-sm btn-outline-warning">Rate</a>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-secondary py-4">No orders yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($orders->hasPages())
      <div class="card-footer">{{ $orders->links() }}</div>
    @endif
  </div>
</div>
@endsection
