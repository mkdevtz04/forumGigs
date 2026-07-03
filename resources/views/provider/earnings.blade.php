@extends('layouts.app')
@section('title', 'Earnings — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-4">Earnings</h2>

  <div class="row g-3 mb-4">
    <div class="col-sm-4">
      <div class="card"><div class="card-body">
        <div class="text-secondary small">In escrow (active orders)</div>
        <div class="fs-1 fw-bold">TZS {{ number_format($summary['in_escrow']) }}</div>
      </div></div>
    </div>
    <div class="col-sm-4">
      <div class="card"><div class="card-body">
        <div class="text-secondary small">Pending payout</div>
        <div class="fs-1 fw-bold" style="color:var(--kh-amber);">TZS {{ number_format($summary['pending_payout']) }}</div>
      </div></div>
    </div>
    <div class="col-sm-4">
      <div class="card"><div class="card-body">
        <div class="text-secondary small">Total paid out</div>
        <div class="fs-1 fw-bold" style="color:var(--kh-teal);">TZS {{ number_format($summary['total_paid']) }}</div>
      </div></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title mb-0">Payout history</h3></div>
    <div class="table-responsive">
      <table class="table card-table">
        <thead><tr><th>Order</th><th>Amount</th><th>Status</th><th>Reference</th><th>Date</th></tr></thead>
        <tbody>
          @forelse($payouts as $payout)
            <tr>
              <td>#{{ $payout->order_id }}</td>
              <td>TZS {{ number_format($payout->amount) }}</td>
              <td>
                <span class="badge {{ ['pending'=>'bg-yellow-lt','sent'=>'bg-green-lt','failed'=>'bg-red-lt'][$payout->status] }}">
                  {{ ucfirst($payout->status) }}
                </span>
              </td>
              <td class="text-secondary">{{ $payout->reference ?? '—' }}</td>
              <td class="text-secondary">{{ $payout->created_at->format('d M Y') }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-secondary py-5">No payouts yet — complete your first order to earn.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($payouts->hasPages())<div class="card-footer">{{ $payouts->links() }}</div>@endif
  </div>
</div>
@endsection
