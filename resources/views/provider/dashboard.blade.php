@extends('layouts.app')
@section('title', 'Provider dashboard — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Provider dashboard</h2>
    <a href="{{ route('provider.gigs.create') }}" class="btn btn-teal"><i class="ti ti-plus me-1"></i> New gig</a>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-sm-4">
      <div class="card"><div class="card-body">
        <div class="text-secondary small">Earnings this month</div>
        <div class="fs-1 fw-bold">TZS {{ number_format($stats['earnings_month']) }}</div>
      </div></div>
    </div>
    <div class="col-sm-4">
      <div class="card"><div class="card-body">
        <div class="text-secondary small">Active orders</div>
        <div class="fs-1 fw-bold">{{ $stats['active'] }}</div>
      </div></div>
    </div>
    <div class="col-sm-4">
      <div class="card"><div class="card-body">
        <div class="text-secondary small">My KaziHub score</div>
        <div class="fs-1 fw-bold" style="color:var(--kh-teal);">{{ round($profile->composite_score) }}</div>
      </div></div>
    </div>
  </div>

  <div class="row g-4">
    {{-- Score breakdown --}}
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">Score breakdown</h3></div>
        <div class="card-body">
          @php
            $factors = [
              ['Completed jobs', $profile->score_jobs,     $weights['jobs']     ?? .30, 'Complete more orders to grow this.'],
              ['Client rating',  $profile->score_rating,   $weights['rating']   ?? .25, 'Deliver quality work to earn 5-star ratings.'],
              ['Response rate',  $profile->score_response, $weights['response'] ?? .20, 'Reply to client messages on every order.'],
              ['Location',       $profile->score_location, $weights['location'] ?? .15, 'Baseline — improves for nearby searches.'],
              ['Price fit',      $profile->score_price,    $weights['price']    ?? .10, 'Price close to your category\'s average.'],
            ];
            $lowest = collect($factors)->sortBy(fn($f) => $f[1])->first();
          @endphp
          @foreach($factors as [$label, $score, $weight, $tip])
            <div class="kh-factor mb-3 {{ $score < 0.5 ? 'kh-factor--low' : '' }}">
              <div class="d-flex justify-content-between">
                <span>{{ $label }} <span class="text-secondary">× {{ $weight * 100 }}%</span></span>
                <span class="fw-medium">{{ number_format($score, 2) }}</span>
              </div>
              <div class="progress"><div class="progress-bar" style="width: {{ $score * 100 }}%"></div></div>
            </div>
          @endforeach

          <div class="alert alert-warning mt-3 mb-0">
            <i class="ti ti-bulb me-1"></i>
            <strong>Improve your weakest factor:</strong> {{ $lowest[0] }} ({{ number_format($lowest[1], 2) }}) — {{ $lowest[3] }}
          </div>
        </div>
      </div>
    </div>

    {{-- Active orders --}}
    <div class="col-lg-7">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0">Orders needing action</h3>
          <a href="{{ route('provider.orders') }}" class="btn btn-sm btn-outline-secondary">All orders</a>
        </div>
        <div class="table-responsive">
          <table class="table card-table">
            <thead><tr><th>Order</th><th>Client</th><th>Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
              @forelse($activeOrders as $order)
                <tr>
                  <td>{{ Str::limit($order->gig->title, 30) }}</td>
                  <td>{{ $order->client->name }}</td>
                  <td>TZS {{ number_format($order->amount) }}</td>
                  <td>@include('client.orders._status', ['status' => $order->status])</td>
                  <td><a href="{{ route('provider.orders.show', $order) }}" class="btn btn-sm btn-teal">Open</a></td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">No active orders right now.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
