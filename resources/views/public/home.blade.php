@extends('layouts.app')
@section('title', 'KaziHub — Hire skilled Tanzanian freelancers')

@section('content')

{{-- ── Hero ──────────────────────────────────────────────── --}}
<section class="kh-hero">
  <div class="container-xl position-relative" style="z-index:1;">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <h1>Skilled Tanzanian freelancers,<br>ranked with <span style="color:var(--kh-teal-lt)">full transparency</span></h1>
        <p class="lead mx-auto mt-3">
          Find web developers, designers, writers and more — ranked by a scoring
          system you can actually see. Pay safely with M-Pesa, Tigo Pesa, or Airtel Money.
        </p>

        <form action="{{ route('gigs.index') }}" method="GET" class="kh-hero-search d-flex mt-4 mx-auto" style="max-width:540px;">
          <input type="text" name="q" class="form-control" placeholder="What service do you need? e.g. logo design">
          <button type="submit" class="btn btn-teal">
            <i class="ti ti-search me-1"></i> Search
          </button>
        </form>

        <p class="mt-3 mb-0" style="color:rgba(255,255,255,.45); font-size:.85rem;">
          Popular: Logo design · Website · Social media · Video editing
        </p>
      </div>
    </div>
  </div>
</section>

{{-- ── Categories ───────────────────────────────────────── --}}
<section class="py-5">
  <div class="container-xl">
    <h2 class="mb-1">Browse by skill</h2>
    <p class="text-secondary mb-4">Eight digital skill categories, hundreds of local providers.</p>

    <div class="row g-3">
      @foreach($categories as $category)
        <div class="col-6 col-md-3">
          <a href="{{ route('gigs.index', ['category' => $category->slug]) }}" class="kh-cat-card">
            <i class="ti {{ $category->icon ?? 'ti-briefcase' }}"></i>
            <div class="name">{{ $category->name }}</div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ── Top providers ────────────────────────────────────── --}}
<section class="py-5 bg-light">
  <div class="container-xl">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <h2 class="mb-1">Top-ranked providers</h2>
        <p class="text-secondary mb-0">Ranked by completed jobs, ratings, response rate, location and price fit.</p>
      </div>
      <a href="{{ route('gigs.index') }}" class="btn btn-outline-secondary">View all</a>
    </div>

    <div class="row g-3">
      @foreach($topProviders as $profile)
        @php $gig = $profile->gigs->first(); @endphp
        <div class="col-md-6 col-lg-4">
          <div class="card kh-gig-card">
            <div class="card-body">
              <div class="d-flex align-items-center gap-3 mb-3">
                <span class="avatar kh-avatar">{{ strtoupper(substr($profile->user->name, 0, 2)) }}</span>
                <div class="flex-fill">
                  <div class="fw-bold">{{ $profile->user->name }}</div>
                  <div class="text-secondary small">
                    <i class="ti ti-map-pin"></i> {{ $profile->user->region ?? 'Tanzania' }}
                    · <i class="ti ti-star-filled text-warning"></i> {{ number_format($profile->avg_rating, 1) }}
                    ({{ $profile->completed_jobs }} jobs)
                  </div>
                </div>
                <span class="kh-score-badge">{{ round($profile->composite_score) }}</span>
              </div>
              @if($gig)
                <div class="fw-medium">{{ $gig->title }}</div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                  <span class="text-secondary small">{{ $gig->category->name ?? '' }}</span>
                  <span class="fw-bold">TZS {{ number_format($gig->price) }}</span>
                </div>
              @endif
              <a href="{{ route('providers.show', $profile->user) }}" class="btn btn-outline-teal w-100 mt-3 btn-sm"
                 style="border-color:var(--kh-teal); color:var(--kh-teal);">
                View profile
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ── How it works ─────────────────────────────────────── --}}
<section class="py-5">
  <div class="container-xl">
    <h2 class="text-center mb-5">How KaziHub works</h2>
    <div class="row g-4 text-center">
      <div class="col-md-3">
        <div class="kh-step-num mb-3">1</div>
        <h4>Search</h4>
        <p class="text-secondary small">Find providers ranked by a transparent 5-factor score — no black-box algorithm.</p>
      </div>
      <div class="col-md-3">
        <div class="kh-step-num mb-3">2</div>
        <h4>Order & pay</h4>
        <p class="text-secondary small">Pay with M-Pesa, Tigo Pesa or Airtel Money. Your money is held safely in escrow.</p>
      </div>
      <div class="col-md-3">
        <div class="kh-step-num mb-3">3</div>
        <h4>Receive work</h4>
        <p class="text-secondary small">The provider delivers. You review and confirm when you're satisfied.</p>
      </div>
      <div class="col-md-3">
        <div class="kh-step-num mb-3">4</div>
        <h4>Rate</h4>
        <p class="text-secondary small">Your rating updates the provider's public score — keeping rankings honest.</p>
      </div>
    </div>
  </div>
</section>

@endsection
