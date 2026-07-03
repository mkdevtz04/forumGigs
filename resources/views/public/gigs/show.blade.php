@extends('layouts.app')
@section('title', $gig->title . ' — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="row g-4">

    {{-- ── Gig details ─────────────────────────────────── --}}
    <div class="col-lg-8">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('gigs.index') }}">Gigs</a></li>
          <li class="breadcrumb-item"><a href="{{ route('gigs.index', ['category' => $gig->category->slug]) }}">{{ $gig->category->name }}</a></li>
          <li class="breadcrumb-item active">{{ Str::limit($gig->title, 40) }}</li>
        </ol>
      </nav>

      <h1>{{ $gig->title }}</h1>

      <div class="d-flex align-items-center gap-3 my-3">
        <span class="avatar kh-avatar">{{ strtoupper(substr($gig->provider->user->name, 0, 2)) }}</span>
        <div>
          <a href="{{ route('providers.show', $gig->provider->user) }}" class="fw-bold">{{ $gig->provider->user->name }}</a>
          <div class="text-secondary small">
            <i class="ti ti-map-pin"></i> {{ $gig->provider->user->district ?? $gig->provider->user->region }}
            · <i class="ti ti-star-filled text-warning"></i> {{ number_format($gig->provider->avg_rating, 1) }}
            ({{ $gig->provider->completed_jobs }} jobs)
          </div>
        </div>
        <span class="kh-score-badge ms-auto">Score {{ round($gig->provider->composite_score) }}</span>
      </div>

      <div class="card">
        <div class="card-body">
          <h3>About this gig</h3>
          <p style="white-space: pre-line;">{{ $gig->description }}</p>
        </div>
      </div>

      {{-- Ratings --}}
      <div class="card mt-4">
        <div class="card-body">
          <h3>Recent reviews</h3>
          @forelse($ratings as $rating)
            <div class="border-bottom py-3">
              <div class="d-flex justify-content-between">
                <span class="fw-medium">{{ $rating->order->client->name ?? 'Client' }}</span>
                <span>
                  @for($i = 1; $i <= 5; $i++)
                    <i class="ti ti-star{{ $i <= $rating->stars ? '-filled text-warning' : ' text-secondary' }}"></i>
                  @endfor
                </span>
              </div>
              @if($rating->comment)
                <p class="text-secondary mb-0 mt-1">{{ $rating->comment }}</p>
              @endif
              <span class="text-secondary small">{{ $rating->created_at->diffForHumans() }}</span>
            </div>
          @empty
            <p class="text-secondary mb-0">No reviews yet — be the first to order.</p>
          @endforelse
        </div>
      </div>
    </div>

    {{-- ── Order box ───────────────────────────────────── --}}
    <div class="col-lg-4">
      <div class="card sticky-top" style="top: 80px;">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-baseline mb-3">
            <span class="text-secondary">Price</span>
            <span class="fs-1 fw-bold">TZS {{ number_format($gig->price) }}</span>
          </div>

          <div class="text-secondary small mb-3 d-flex flex-column gap-2">
            <span><i class="ti ti-shield-check text-teal me-1" style="color:var(--kh-teal)"></i> Payment held in escrow until you confirm</span>
            <span><i class="ti ti-device-mobile me-1" style="color:var(--kh-teal)"></i> Pay with M-Pesa, Tigo Pesa, or Airtel Money</span>
            <span><i class="ti ti-message me-1" style="color:var(--kh-teal)"></i> Message the provider before and after ordering</span>
          </div>

          @auth
            @if(auth()->user()->role === 'client')
              <form action="{{ route('client.orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="gig_id" value="{{ $gig->id }}">
                <div class="mb-3">
                  <label class="form-label">Describe what you need</label>
                  <textarea name="requirements" rows="3" class="form-control" placeholder="Brief the provider on your requirements..."></textarea>
                </div>
                <button type="submit" class="btn btn-teal w-100">
                  <i class="ti ti-shopping-cart me-1"></i> Order now
                </button>
              </form>
            @else
              <div class="alert alert-info mb-0">Sign in with a client account to order this gig.</div>
            @endif
          @endauth

          @guest
            <a href="{{ route('register') }}" class="btn btn-teal w-100">
              Sign up to order
            </a>
            <p class="text-center text-secondary small mt-2 mb-0">
              Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </p>
          @endguest
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
