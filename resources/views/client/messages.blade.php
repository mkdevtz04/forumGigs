@extends('layouts.app')
@section('title', 'Messages — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-4">Messages</h2>
  <div class="card">
    <div class="list-group list-group-flush">
      @forelse($orders as $order)
        <a href="{{ route('client.orders.show', $order) }}" class="list-group-item list-group-item-action">
          <div class="d-flex align-items-center gap-3">
            <span class="avatar kh-avatar">{{ strtoupper(substr($order->gig->provider->user->name, 0, 2)) }}</span>
            <div class="flex-fill">
              <div class="fw-medium">{{ $order->gig->provider->user->name }}</div>
              <div class="text-secondary small">
                {{ Str::limit(optional($order->messages->first())->body, 60) }}
              </div>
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
