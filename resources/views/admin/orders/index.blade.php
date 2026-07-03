@extends('layouts.app')
@section('title', 'Orders — Admin — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-4">All orders</h2>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="">All statuses</option>
        @foreach(['pending_payment','paid_escrow','delivered','completed','disputed','refunded'] as $s)
          <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2"><button type="submit" class="btn btn-teal w-100">Filter</button></div>
  </form>

  <div class="card">
    <div class="table-responsive">
      <table class="table card-table">
        <thead><tr><th>#</th><th>Gig</th><th>Client</th><th>Provider</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
          @forelse($orders as $order)
            <tr>
              <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
              <td>{{ Str::limit($order->gig->title, 28) }}</td>
              <td>{{ $order->client->name }}</td>
              <td>{{ $order->gig->provider->user->name }}</td>
              <td>TZS {{ number_format($order->amount) }}</td>
              <td>@include('client.orders._status', ['status' => $order->status])</td>
              <td class="text-secondary">{{ $order->created_at->format('d M Y') }}</td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-secondary py-5">No orders found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($orders->hasPages())<div class="card-footer">{{ $orders->links() }}</div>@endif
  </div>
</div>
@endsection
