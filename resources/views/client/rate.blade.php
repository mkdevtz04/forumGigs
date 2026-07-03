@extends('layouts.app')
@section('title', 'Rate provider — KaziHub')

@section('content')
<div class="kh-auth-wrap">
  <div class="container-xl">
    <div class="card kh-auth-card">
      <div class="card-body p-4 text-center">
        <span class="avatar avatar-lg kh-avatar mb-3">{{ strtoupper(substr($order->gig->provider->user->name, 0, 2)) }}</span>
        <h2 class="mb-1">How was working with {{ $order->gig->provider->user->name }}?</h2>
        <p class="text-secondary">{{ Str::limit($order->gig->title, 50) }}</p>

        <form method="POST" action="{{ route('client.orders.rate.submit', $order) }}">
          @csrf

          <div class="d-flex justify-content-center gap-2 my-4" id="stars">
            @for($i = 1; $i <= 5; $i++)
              <label style="cursor:pointer;">
                <input type="radio" name="stars" value="{{ $i }}" class="d-none" @checked(old('stars') == $i) required>
                <i class="ti ti-star fs-1 text-secondary star-icon" data-value="{{ $i }}"></i>
              </label>
            @endfor
          </div>
          @error('stars')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

          <textarea name="comment" rows="3" class="form-control mb-3"
                    placeholder="Optional — tell others about your experience">{{ old('comment') }}</textarea>

          <button type="submit" class="btn btn-teal w-100">Submit rating</button>
          <p class="text-secondary small mt-3 mb-0">
            Your rating directly updates this provider's public KaziHub score.
          </p>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const icons = document.querySelectorAll('.star-icon');
  function paint(n) {
    icons.forEach(el => {
      const v = +el.dataset.value;
      el.className = 'ti fs-1 star-icon ' + (v <= n ? 'ti-star-filled text-warning' : 'ti-star text-secondary');
      el.dataset.value = v;
    });
  }
  icons.forEach(el => {
    el.addEventListener('click', () => {
      el.previousElementSibling ?? el.closest('label').querySelector('input').click();
      paint(+el.dataset.value);
    });
    el.addEventListener('mouseenter', () => paint(+el.dataset.value));
  });
</script>
@endpush
