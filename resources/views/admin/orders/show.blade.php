@extends('layouts.app')
@section('title', 'Order #' . $order->id . ' — Admin — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Order #{{ $order->id }}</h2>
        @include('client.orders._status', ['status' => $order->status])
      </div>

      <div class="card mb-4"><div class="card-body">
        <h3>{{ $order->gig->title }}</h3>
        <div class="row text-secondary small mt-2">
          <div class="col-6">
            <div><strong>Client:</strong> {{ $order->client->name }} ({{ $order->client->phone }})</div>
            <div><strong>Provider:</strong> {{ $order->gig->provider->user->name }} ({{ $order->gig->provider->user->phone }})</div>
          </div>
          <div class="col-6">
            <div><strong>Created:</strong> {{ $order->created_at->format('d M Y, H:i') }}</div>
            <div><strong>Delivered:</strong> {{ $order->delivered_at?->format('d M Y, H:i') ?? '—' }}</div>
          </div>
        </div>
        @if($order->requirements)
          <div class="mt-3"><strong>Brief:</strong>
            <p class="text-secondary mb-0" style="white-space:pre-line;">{{ $order->requirements }}</p>
          </div>
        @endif
      </div></div>

      {{-- Full message thread for dispute evidence --}}
      <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">Message history ({{ $order->messages->count() }})</h3></div>
        <div class="card-body" style="max-height:400px; overflow-y:auto;">
          @forelse($order->messages as $message)
            <div class="border-bottom py-2 small">
              <strong>{{ $message->sender->name }}</strong>
              <span class="text-secondary">· {{ $message->created_at->format('d M, H:i') }}</span>
              <div>{{ $message->body }}</div>
            </div>
          @empty
            <p class="text-secondary mb-0">No messages exchanged.</p>
          @endforelse
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      @if($order->status === 'disputed')
        <div class="card border-danger mb-3">
          <div class="card-header bg-red-lt"><h3 class="card-title mb-0">Resolve dispute</h3></div>
          <div class="card-body">
            <p class="text-secondary small">Review the messages and evidence, then decide.</p>
            <form method="POST" action="{{ route('admin.orders.resolve', $order) }}" class="mb-2"
                  onsubmit="return confirm('Release TZS {{ number_format($order->amount) }} to the provider?')">
              @csrf
              <input type="hidden" name="resolution" value="complete">
              <button type="submit" class="btn btn-teal w-100">
                <i class="ti ti-check me-1"></i> Provider's favour — release payment
              </button>
            </form>
            <form method="POST" action="{{ route('admin.orders.resolve', $order) }}"
                  onsubmit="return confirm('Mark as refunded to the client? Process the actual refund in PalmPesa.')">
              @csrf
              <input type="hidden" name="resolution" value="refund">
              <button type="submit" class="btn btn-outline-danger w-100">
                <i class="ti ti-arrow-back me-1"></i> Client's favour — refund
              </button>
            </form>
          </div>
        </div>
      @endif

      <div class="card">
        <div class="card-header"><h4 class="card-title mb-0">Transactions</h4></div>
        <div class="card-body">
          @forelse($order->transactions as $tx)
            <div class="d-flex justify-content-between border-bottom py-2 small">
              <div>
                <div class="fw-medium">{{ ucfirst($tx->type) }} · {{ $tx->channel ?? 'Mobile money' }}</div>
                <div class="text-secondary">{{ $tx->reference }}</div>
                <div class="text-secondary">{{ $tx->msisdn }} · {{ $tx->created_at->format('d M, H:i') }}</div>
              </div>
              <span class="badge {{ ['pending'=>'bg-yellow-lt','success'=>'bg-green-lt','failed'=>'bg-red-lt'][$tx->status] }}">
                {{ ucfirst($tx->status) }}
              </span>
            </div>
          @empty
            <p class="text-secondary small mb-0">No transactions.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
