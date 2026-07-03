@extends('layouts.app')
@section('title', 'Ranking weights — Admin — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="row justify-content-center"><div class="col-lg-7">
    <h2 class="mb-1">Ranking algorithm weights</h2>
    <p class="text-secondary mb-4">
      Adjust how much each factor contributes to provider scores.
      Weights must total exactly 100%. Saving recomputes every provider's score immediately.
    </p>

    <div class="card"><div class="card-body">
      <form method="POST" action="{{ route('admin.ranking.update') }}" id="weightsForm">
        @csrf @method('PUT')

        @php
          $labels = [
            'jobs'     => ['Completed jobs',   'Rewards experienced providers'],
            'rating'   => ['Client rating',    'Rewards quality of work'],
            'response' => ['Response rate',    'Rewards communication'],
            'location' => ['Location proximity','Favours nearby providers'],
            'price'    => ['Price fit',        'Favours market-rate pricing'],
          ];
        @endphp

        @foreach($weights as $weight)
          <div class="mb-4">
            <div class="d-flex justify-content-between mb-1">
              <label class="form-label mb-0">
                {{ $labels[$weight->factor][0] ?? ucfirst($weight->factor) }}
                <span class="text-secondary small d-block">{{ $labels[$weight->factor][1] ?? '' }}</span>
              </label>
              <span class="fw-bold" id="val-{{ $weight->factor }}">{{ $weight->weight * 100 }}%</span>
            </div>
            <input type="range" class="form-range weight-slider" min="0" max="100" step="5"
                   name="weights[{{ $weight->factor }}]"
                   data-factor="{{ $weight->factor }}"
                   value="{{ $weight->weight * 100 }}">
          </div>
        @endforeach

        <div class="d-flex justify-content-between align-items-center border-top pt-3">
          <span>Total: <strong id="total">100%</strong></span>
          <button type="submit" class="btn btn-teal" id="saveBtn">
            <i class="ti ti-refresh me-1"></i> Save & recompute all scores
          </button>
        </div>
      </form>
    </div></div>
  </div></div>
</div>
@endsection

@push('scripts')
<script>
  const sliders = document.querySelectorAll('.weight-slider');
  const totalEl = document.getElementById('total');
  const saveBtn = document.getElementById('saveBtn');

  function refresh() {
    let total = 0;
    sliders.forEach(s => {
      total += +s.value;
      document.getElementById('val-' + s.dataset.factor).textContent = s.value + '%';
    });
    totalEl.textContent = total + '%';
    totalEl.style.color = total === 100 ? 'var(--kh-teal)' : '#d63939';
    saveBtn.disabled = total !== 100;
  }

  sliders.forEach(s => s.addEventListener('input', refresh));
  refresh();

  // Convert percentages back to decimals on submit
  document.getElementById('weightsForm').addEventListener('submit', () => {
    sliders.forEach(s => s.value = s.value / 100);
  });
</script>
@endpush
