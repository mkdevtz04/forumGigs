@extends('layouts.app')
@section('title', 'Messages — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-1">Messages</h2>
  <p class="text-secondary mb-4">Replying on every order improves your Response Rate score.</p>
  <div class="card">
    <div class="list-group list-group-flush">
      @forelse($orders as $order)
        <a href="{{ route('provider.orders.show', $order) }}" class="list-group-item list-group-item-action">
          <div class="d-flex align-items-center gap-3">
            <span class="avatar kh-avatar">{{ strtoupper(substr($order->client->name, 0, 2)) }}</span>
            <div class="flex-fill">
              <div class="fw-medium">{{ $order->client->name }}</div>
              <div class="text-secondary small">{{ Str::limit(optional($order->messages->first())->body, 60) }}</div>
            </div>
            <div class="text-secondary small">Order #{{ $order->id }}</div>
          </div>
        </a>
      @empty
        <div class="list-group-item text-center text-secondary py-5">No conversations yet.</div>
      @endforelse
    </div>
  </div>
</div>
@endsection
