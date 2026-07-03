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

      <div class="card mb-4"><div class="card-body">
        <h3>{{ $order->gig->title }}</h3>
        <div class="text-secondary">Client: {{ $order->client->name }} · Ordered {{ $order->created_at->format('d M Y, H:i') }}</div>
        @if($order->requirements)
          <div class="mt-3">
            <div class="fw-medium mb-1">Client's brief</div>
            <p class="text-secondary mb-0" style="white-space:pre-line;">{{ $order->requirements }}</p>
          </div>
        @endif
      </div></div>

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
            <p class="text-secondary text-center mb-0">No messages yet. Replying quickly boosts your Response Rate score.</p>
          @endforelse
        </div>
        <div class="card-footer">
          <form method="POST" action="{{ route('provider.messages.store', $order) }}" class="d-flex gap-2">
            @csrf
            <input type="text" name="body" class="form-control" placeholder="Reply to your client…" required maxlength="2000">
            <button type="submit" class="btn btn-teal"><i class="ti ti-send"></i></button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card"><div class="card-body">
        <div class="d-flex justify-content-between mb-3">
          <span class="text-secondary">You'll earn</span>
          <span class="fw-bold fs-3">TZS {{ number_format($order->amount) }}</span>
        </div>

        @if($order->status === 'paid_escrow')
          <div class="alert alert-info">
            <i class="ti ti-shield-check me-1"></i>
            Payment secured in escrow. Deliver the work, then mark it as delivered.
          </div>
          <form method="POST" action="{{ route('provider.orders.deliver', $order) }}"
                onsubmit="return confirm('Mark this order as delivered? The client will be asked to confirm.')">
            @csrf
            <button type="submit" class="btn btn-teal w-100">
              <i class="ti ti-package-export me-1"></i> Mark as delivered
            </button>
          </form>
        @elseif($order->status === 'delivered')
          <div class="alert alert-success mb-0">
            <i class="ti ti-hourglass me-1"></i>
            Waiting for the client to confirm delivery. Payment releases automatically on confirmation.
          </div>
        @elseif($order->status === 'completed')
          <div class="alert alert-success mb-0">
            <i class="ti ti-circle-check me-1"></i>
            Completed {{ $order->completed_at?->diffForHumans() }} — payout queued in <a href="{{ route('provider.earnings') }}">Earnings</a>.
          </div>
        @elseif($order->status === 'disputed')
          <div class="alert alert-danger mb-0">
            <i class="ti ti-alert-triangle me-1"></i>
            The client opened a dispute. KaziHub admin will review and contact both parties.
          </div>
        @endif
      </div></div>

      @if($order->rating)
        <div class="card mt-3"><div class="card-body text-center">
          <div class="text-secondary small mb-1">Client's rating</div>
          @for($i = 1; $i <= 5; $i++)
            <i class="ti ti-star{{ $i <= $order->rating->stars ? '-filled text-warning' : ' text-secondary' }}"></i>
          @endfor
          @if($order->rating->comment)
            <p class="text-secondary small mt-2 mb-0">"{{ $order->rating->comment }}"</p>
          @endif
        </div></div>
      @endif
    </div>
  </div>
</div>
@endsection
