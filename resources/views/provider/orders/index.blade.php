@extends('layouts.app')
@section('title', 'Orders — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-4">Orders</h2>
  <div class="card">
    <div class="table-responsive">
      <table class="table card-table">
        <thead><tr><th>#</th><th>Gig</th><th>Client</th><th>Amount</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
          @forelse($orders as $order)
            <tr>
              <td class="text-secondary">#{{ $order->id }}</td>
              <td>{{ Str::limit($order->gig->title, 32) }}</td>
              <td>{{ $order->client->name }}</td>
              <td>TZS {{ number_format($order->amount) }}</td>
              <td>@include('client.orders._status', ['status' => $order->status])</td>
              <td class="text-secondary">{{ $order->created_at->format('d M') }}</td>
              <td><a href="{{ route('provider.orders.show', $order) }}" class="btn btn-sm">Open</a></td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-secondary py-5">No orders yet — they'll appear here once a client pays.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($orders->hasPages())<div class="card-footer">{{ $orders->links() }}</div>@endif
  </div>
</div>
@endsection
