@extends('layouts.app')
@section('title', 'Pay for order #' . $order->id . ' — KaziHub')

@section('content')
<div class="kh-auth-wrap">
  <div class="container-xl">
    <div class="card kh-auth-card">
      <div class="card-body p-4">

        <div class="text-center mb-4">
          <h2 class="mb-1">Complete your payment</h2>
          <p class="text-secondary mb-0">Order #{{ $order->id }} · {{ Str::limit($order->gig->title, 45) }}</p>
        </div>

        <div class="d-flex justify-content-between align-items-baseline bg-light rounded-3 p-3 mb-4">
          <span class="text-secondary">Amount to pay</span>
          <span class="fs-1 fw-bold">TZS {{ number_format($order->amount) }}</span>
        </div>

        <div class="d-flex justify-content-center gap-3 mb-4 text-secondary small">
          <span><i class="ti ti-device-mobile"></i> M-Pesa</span>
          <span><i class="ti ti-device-mobile"></i> Tigo Pesa</span>
          <span><i class="ti ti-device-mobile"></i> Airtel Money</span>
          <span><i class="ti ti-device-mobile"></i> HaloPesa</span>
        </div>

        <form method="POST" action="{{ route('client.orders.pay.submit', $order) }}" id="payForm">
          @csrf
          <div class="mb-3">
            <label class="form-label">Mobile money number</label>
            <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                   class="form-control form-control-lg @error('phone') is-invalid @enderror"
                   placeholder="0744 000 000" required>
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <small class="form-hint">A payment prompt will be pushed to this number. Works with any Tanzanian network.</small>
          </div>

          <button type="submit" class="btn btn-teal w-100 btn-lg" id="payBtn">
            <i class="ti ti-send me-1"></i> Send payment request
          </button>
        </form>

        @if($pendingTx)
          <div class="alert alert-info mt-4 mb-0" id="waitingBox">
            <div class="d-flex align-items-center gap-3">
              <div class="spinner-border spinner-border-sm" role="status"></div>
              <div>
                <strong>Waiting for confirmation…</strong><br>
                <span class="small">Enter your PIN on your phone. This page updates automatically.</span>
              </div>
            </div>
          </div>
        @endif

        <p class="text-center text-secondary small mt-3 mb-0">
          <i class="ti ti-shield-check me-1"></i>
          Held safely in escrow — released to the provider only when you confirm delivery.
        </p>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@if($pendingTx)
<script>
  // Poll payment status every 4s; webhook usually lands within seconds
  const poll = setInterval(async () => {
    try {
      const res  = await fetch("{{ route('client.orders.pay.status', $order) }}");
      const data = await res.json();
      if (data.order_status === 'paid_escrow') {
        clearInterval(poll);
        window.location = "{{ route('client.orders.show', $order) }}";
      } else if (data.tx_status === 'failed') {
        clearInterval(poll);
        document.getElementById('waitingBox').outerHTML =
          '<div class="alert alert-danger mt-4 mb-0">Payment failed or was cancelled. Try again.</div>';
      }
    } catch (e) { /* network hiccup — keep polling */ }
  }, 4000);
</script>
@endif
@endpush
