@extends('layouts.app')
@section('title', 'Order #' . $order->id . ' — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="row g-4">

    <div class="col-lg-8">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Order #{{ $order->id }}</h2>
        @include('client.orders._status', ['status' => $order->status])
      </div>

      <div class="card mb-4">
        <div class="card-body">
          <h3>{{ $order->gig->title }}</h3>
          <div class="text-secondary">
            Provider: <a href="{{ route('providers.show', $order->gig->provider->user) }}">{{ $order->gig->provider->user->name }}</a>
            · Ordered {{ $order->created_at->format('d M Y, H:i') }}
          </div>
          @if($order->requirements)
            <div class="mt-3">
              <div class="fw-medium mb-1">Your brief</div>
              <p class="text-secondary mb-0" style="white-space:pre-line;">{{ $order->requirements }}</p>
            </div>
          @endif
        </div>
      </div>

      {{-- Messages thread --}}
      <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">Messages</h3></div>
        <div class="card-body" style="max-height:380px; overflow-y:auto;">
          @forelse($order->messages as $message)
            <div class="d-flex mb-3 {{ $message->sender_id === auth()->id() ? 'justify-content-end' : '' }}">
              <div class="p-2 px-3 rounded-3 {{ $message->sender_id === auth()->id() ? 'text-white' : 'bg-light' }}"
                   style="max-width:75%; {{ $message->sender_id === auth()->id() ? 'background:var(--kh-teal);' : '' }}">
                <div>{{ $message->body }}</div>
                <div class="small {{ $message->sender_id === auth()->id() ? 'text-white-50' : 'text-secondary' }}">
                  {{ $message->created_at->format('d M, H:i') }}
                </div>
              </div>
            </div>
          @empty
            <p class="text-secondary text-center mb-0">No messages yet — say hello to your provider.</p>
          @endforelse
        </div>
        <div class="card-footer">
          <form method="POST" action="{{ route('client.messages.store', $order) }}" class="d-flex gap-2">
            @csrf
            <input type="text" name="body" class="form-control" placeholder="Type a message…" required maxlength="2000">
            <button type="submit" class="btn btn-teal"><i class="ti ti-send"></i></button>
          </form>
        </div>
      </div>
    </div>

    {{-- Sidebar actions --}}
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between mb-3">
            <span class="text-secondary">Amount</span>
            <span class="fw-bold fs-3">TZS {{ number_format($order->amount) }}</span>
          </div>

          @if($order->status === 'pending_payment')
            <a href="{{ route('client.orders.pay', $order) }}" class="btn btn-teal w-100 mb-2">
              <i class="ti ti-device-mobile me-1"></i> Complete payment
            </a>

          @elseif($order->status === 'paid_escrow')
            <div class="alert alert-info">
              <i class="ti ti-shield-check me-1"></i>
              Your payment is held in escrow. The provider is working on your order.
            </div>
            <form method="POST" action="{{ route('client.orders.dispute', $order) }}"
                  onsubmit="return confirm('Open a dispute on this order?')">
              @csrf
              <button type="submit" class="btn btn-outline-danger w-100">Open dispute</button>
            </form>

          @elseif($order->status === 'delivered')
            <div class="alert alert-success">
              <i class="ti ti-package me-1"></i>
              The provider marked this order as delivered
              {{ $order->delivered_at?->diffForHumans() }}.
              Review the work, then confirm to release payment.
            </div>
            <form method="POST" action="{{ route('client.orders.confirm', $order) }}" class="mb-2"
                  onsubmit="return confirm('Confirm delivery and release payment to the provider?')">
              @csrf
              <button type="submit" class="btn btn-teal w-100">
                <i class="ti ti-check me-1"></i> Confirm & release payment
              </button>
            </form>
            <form method="POST" action="{{ route('client.orders.dispute', $order) }}"
                  onsubmit="return confirm('Open a dispute on this order?')">
              @csrf
              <button type="submit" class="btn btn-outline-danger w-100">Something's wrong — dispute</button>
            </form>

          @elseif($order->status === 'completed')
            @if(!$order->rating)
              <a href="{{ route('client.orders.rate', $order) }}" class="btn btn-warning w-100">
                <i class="ti ti-star me-1"></i> Rate this provider
              </a>
            @else
              <div class="text-center">
                <div class="text-secondary small mb-1">Your rating</div>
                @for($i = 1; $i <= 5; $i++)
                  <i class="ti ti-star{{ $i <= $order->rating->stars ? '-filled text-warning' : ' text-secondary' }}"></i>
                @endfor
              </div>
            @endif

          @elseif($order->status === 'disputed')
            <div class="alert alert-danger mb-0">
              <i class="ti ti-alert-triangle me-1"></i>
              This order is under review by KaziHub admin.
            </div>
          @endif
        </div>
      </div>

      {{-- Payment history --}}
      @if($order->transactions->count())
        <div class="card mt-3">
          <div class="card-header"><h4 class="card-title mb-0">Payment history</h4></div>
          <div class="card-body">
            @foreach($order->transactions as $tx)
              <div class="d-flex justify-content-between border-bottom py-2 small">
                <div>
                  <div class="fw-medium">{{ $tx->channel ?? 'Mobile money' }}</div>
                  <div class="text-secondary">{{ $tx->created_at->format('d M, H:i') }} · {{ $tx->msisdn }}</div>
                </div>
                <span class="badge {{ ['pending' => 'bg-yellow-lt', 'success' => 'bg-green-lt', 'failed' => 'bg-red-lt'][$tx->status] }}">
                  {{ ucfirst($tx->status) }}
                </span>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>

  </div>
</div>
@endsection
