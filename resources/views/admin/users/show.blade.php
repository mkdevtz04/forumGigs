@extends('layouts.app')
@section('title', $user->name . ' — Admin — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="d-flex align-items-center gap-3 mb-4">
    <span class="avatar avatar-lg kh-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
    <div>
      <h2 class="mb-0">{{ $user->name }}
        @if($user->is_verified)<i class="ti ti-rosette-discount-check" style="color:var(--kh-teal)"></i>@endif
      </h2>
      <div class="text-secondary">{{ ucfirst($user->role) }} · {{ $user->email }} · {{ $user->phone }} · {{ $user->region ?? 'No region' }}</div>
    </div>
  </div>

  @if($user->role === 'provider' && $user->providerProfile)
    <div class="row g-3 mb-4">
      <div class="col-sm-3"><div class="card"><div class="card-body p-3">
        <div class="text-secondary small">Score</div><div class="fs-2 fw-bold">{{ round($user->providerProfile->composite_score) }}</div>
      </div></div></div>
      <div class="col-sm-3"><div class="card"><div class="card-body p-3">
        <div class="text-secondary small">Completed jobs</div><div class="fs-2 fw-bold">{{ $user->providerProfile->completed_jobs }}</div>
      </div></div></div>
      <div class="col-sm-3"><div class="card"><div class="card-body p-3">
        <div class="text-secondary small">Rating</div><div class="fs-2 fw-bold">{{ number_format($user->providerProfile->avg_rating, 1) }}</div>
      </div></div></div>
      <div class="col-sm-3"><div class="card"><div class="card-body p-3">
        <div class="text-secondary small">Gigs</div><div class="fs-2 fw-bold">{{ $user->providerProfile->gigs->count() }}</div>
      </div></div></div>
    </div>
  @endif

  @if($user->role === 'client')
    <div class="card">
      <div class="card-header"><h3 class="card-title mb-0">Order history</h3></div>
      <div class="table-responsive">
        <table class="table card-table">
          <thead><tr><th>#</th><th>Gig</th><th>Amount</th><th>Status</th></tr></thead>
          <tbody>
            @forelse($user->ordersAsClient as $order)
              <tr>
                <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
                <td>{{ Str::limit($order->gig->title, 40) }}</td>
                <td>TZS {{ number_format($order->amount) }}</td>
                <td>@include('client.orders._status', ['status' => $order->status])</td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-secondary py-4">No orders.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  @endif
</div>
@endsection
