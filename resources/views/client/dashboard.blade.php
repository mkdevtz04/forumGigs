@extends('layouts.app')
@section('title', 'My dashboard — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-4">Welcome back, {{ auth()->user()->name }}</h2>

  <div class="row g-3 mb-4">
    <div class="col-sm-4">
      <div class="card"><div class="card-body">
        <div class="text-secondary small">Active orders</div>
        <div class="fs-1 fw-bold">{{ $stats['active'] }}</div>
      </div></div>
    </div>
    <div class="col-sm-4">
      <div class="card"><div class="card-body">
        <div class="text-secondary small">Completed orders</div>
        <div class="fs-1 fw-bold">{{ $stats['completed'] }}</div>
      </div></div>
    </div>
    <div class="col-sm-4">
      <div class="card"><div class="card-body">
        <div class="text-secondary small">Total spent</div>
        <div class="fs-1 fw-bold">TZS {{ number_format($stats['spent']) }}</div>
      </div></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Recent orders</h3>
      <a href="{{ route('client.orders') }}" class="btn btn-sm btn-outline-secondary">View all</a>
    </div>
    <div class="table-responsive">
      <table class="table card-table">
        <thead><tr><th>Gig</th><th>Provider</th><th>Amount</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @forelse($recentOrders as $order)
            <tr>
              <td>{{ Str::limit($order->gig->title, 40) }}</td>
              <td>{{ $order->gig->provider->user->name }}</td>
              <td>TZS {{ number_format($order->amount) }}</td>
              <td>@include('client.orders._status', ['status' => $order->status])</td>
              <td><a href="{{ route('client.orders.show', $order) }}" class="btn btn-sm">Open</a></td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-secondary py-4">
              No orders yet — <a href="{{ route('gigs.index') }}">browse gigs</a> to get started.
            </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
