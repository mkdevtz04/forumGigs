@extends('layouts.app')
@section('title', $user->name . ' — Provider profile — KaziHub')

@section('content')

{{-- ── Profile header ──────────────────────────────────── --}}
<div class="kh-profile-header">
  <div class="container-xl">
    <div class="d-flex align-items-center gap-4 flex-wrap">
      <span class="avatar avatar-xl">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
      <div class="flex-fill">
        <h1 class="mb-1 text-white">{{ $user->name }}
          @if($user->is_verified)
            <i class="ti ti-rosette-discount-check" style="color:var(--kh-teal-lt)" title="Verified"></i>
          @endif
        </h1>
        <div style="color:rgba(255,255,255,.6);">
          <i class="ti ti-map-pin"></i> {{ $user->district }}, {{ $user->region }}
          · Member since {{ $user->created_at->format('M Y') }}
        </div>
        @if($profile->bio)
          <p class="mt-2 mb-0" style="color:rgba(255,255,255,.75); max-width:600px;">{{ $profile->bio }}</p>
        @endif
      </div>
      <div class="text-center">
        <div class="fs-1 fw-bold" style="color:var(--kh-teal-lt);">{{ round($profile->composite_score) }}</div>
        <div style="color:rgba(255,255,255,.5); font-size:.8rem;">KaziHub score</div>
      </div>
    </div>
  </div>
</div>

<div class="container-xl pb-5">
  <div class="row g-4">

    {{-- ── Score transparency panel ─────────────────────── --}}
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h3 class="mb-1">Score breakdown</h3>
          <p class="text-secondary small">Every provider on KaziHub is ranked by the same five public factors. No hidden algorithm.</p>

          @foreach([
            ['Completed jobs', $profile->score_jobs,     $weights['jobs']     ?? 0.30, $profile->completed_jobs . ' jobs'],
            ['Client rating',  $profile->score_rating,   $weights['rating']   ?? 0.25, number_format($profile->avg_rating, 1) . ' / 5.0'],
            ['Response rate',  $profile->score_response, $weights['response'] ?? 0.20, number_format($profile->response_rate) . '%'],
            ['Location',       $profile->score_location, $weights['location'] ?? 0.15, $user->region],
            ['Price fit',      $profile->score_price,    $weights['price']    ?? 0.10, 'vs category median'],
          ] as [$label, $score, $weight, $detail])
            <div class="kh-factor mb-3 {{ $score < 0.5 ? 'kh-factor--low' : '' }}">
              <div class="d-flex justify-content-between">
                <span>{{ $label }} <span class="text-secondary">× {{ $weight * 100 }}%</span></span>
                <span class="fw-medium">{{ number_format($score, 2) }}</span>
              </div>
              <div class="progress">
                <div class="progress-bar" style="width: {{ $score * 100 }}%"></div>
              </div>
              <div class="text-secondary" style="font-size:.7rem;">{{ $detail }}</div>
            </div>
          @endforeach

          <div class="border-top pt-3 mt-3 d-flex justify-content-between">
            <span class="fw-bold">Composite score</span>
            <span class="fw-bold" style="color:var(--kh-teal);">{{ number_format($profile->composite_score, 1) }} / 100</span>
          </div>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-body d-flex flex-column gap-2 text-secondary small">
          <span><i class="ti ti-briefcase me-2" style="color:var(--kh-teal)"></i>{{ $profile->completed_jobs }} jobs completed</span>
          <span><i class="ti ti-star me-2" style="color:var(--kh-teal)"></i>{{ number_format($profile->avg_rating, 1) }} average rating</span>
          <span><i class="ti ti-clock me-2" style="color:var(--kh-teal)"></i>{{ number_format($profile->response_rate) }}% response rate</span>
        </div>
      </div>
    </div>

    {{-- ── Gigs + reviews ───────────────────────────────── --}}
    <div class="col-lg-8">
      <h3>Active gigs ({{ $profile->gigs->count() }})</h3>
      <div class="row g-3 mb-4">
        @forelse($profile->gigs as $gig)
          <div class="col-md-6">
            <div class="card kh-gig-card">
              <div class="card-body">
                <span class="badge bg-secondary-lt mb-2">{{ $gig->category->name }}</span>
                <a href="{{ route('gigs.show', $gig) }}" class="fw-bold d-block text-dark">{{ $gig->title }}</a>
                <div class="d-flex justify-content-between align-items-center mt-3">
                  <span class="fw-bold">TZS {{ number_format($gig->price) }}</span>
                  <a href="{{ route('gigs.show', $gig) }}" class="btn btn-sm btn-teal">View</a>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12"><p class="text-secondary">No active gigs right now.</p></div>
        @endforelse
      </div>

      <h3>Reviews ({{ $ratings->count() }})</h3>
      <div class="card">
        <div class="card-body">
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
            <p class="text-secondary mb-0">No reviews yet.</p>
          @endforelse
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
