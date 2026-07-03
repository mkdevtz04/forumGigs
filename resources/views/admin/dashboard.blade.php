@extends('layouts.app')
@section('title', 'Admin — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-4">Admin dashboard</h2>

  <div class="row g-3 mb-4">
    @foreach([
      ['Total users', number_format($stats['users']), 'ti-users'],
      ['Providers', number_format($stats['providers']), 'ti-briefcase'],
      ['Clients', number_format($stats['clients']), 'ti-shopping-cart'],
      ['Orders today', number_format($stats['orders_today']), 'ti-package'],
      ['Total revenue', 'TZS ' . number_format($stats['revenue']), 'ti-cash'],
      ['Open disputes', number_format($stats['disputes']), 'ti-alert-triangle'],
    ] as [$label, $value, $icon])
      <div class="col-6 col-lg-2">
        <div class="card"><div class="card-body p-3">
          <div class="text-secondary small"><i class="ti {{ $icon }} me-1"></i>{{ $label }}</div>
          <div class="fs-2 fw-bold">{{ $value }}</div>
        </div></div>
      </div>
    @endforeach
  </div>

  <div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary"><i class="ti ti-users me-1"></i>Manage users</a>
    <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary"><i class="ti ti-package me-1"></i>All orders</a>
    <a href="{{ route('admin.ranking') }}" class="btn btn-outline-secondary"><i class="ti ti-adjustments me-1"></i>Ranking weights</a>
    <a href="{{ route('admin.categories') }}" class="btn btn-outline-secondary"><i class="ti ti-category me-1"></i>Categories</a>
  </div>

  @if($disputes->count())
    <div class="card mb-4 border-danger">
      <div class="card-header bg-red-lt"><h3 class="card-title mb-0"><i class="ti ti-alert-triangle me-1"></i>Disputes needing resolution</h3></div>
      <div class="table-responsive">
        <table class="table card-table">
          <thead><tr><th>#</th><th>Gig</th><th>Client</th><th>Provider</th><th>Amount</th><th></th></tr></thead>
          <tbody>
            @foreach($disputes as $order)
              <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ Str::limit($order->gig->title, 30) }}</td>
                <td>{{ $order->client->name }}</td>
                <td>{{ $order->gig->provider->user->name }}</td>
                <td>TZS {{ number_format($order->amount) }}</td>
                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-danger">Resolve</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  <div class="card">
    <div class="card-header"><h3 class="card-title mb-0">Recent orders</h3></div>
    <div class="table-responsive">
      <table class="table card-table">
        <thead><tr><th>#</th><th>Gig</th><th>Client</th><th>Provider</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
          @foreach($recentOrders as $order)
            <tr>
              <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
              <td>{{ Str::limit($order->gig->title, 28) }}</td>
              <td>{{ $order->client->name }}</td>
              <td>{{ $order->gig->provider->user->name }}</td>
              <td>TZS {{ number_format($order->amount) }}</td>
              <td>@include('client.orders._status', ['status' => $order->status])</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
