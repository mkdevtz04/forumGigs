@extends('layouts.app')
@section('title', 'Browse gigs — KaziHub')

@section('content')
<div class="container-xl py-4">

  <div class="row">
    {{-- ── Filters sidebar ─────────────────────────────── --}}
    <div class="col-lg-3 mb-4">
      <form method="GET" action="{{ route('gigs.index') }}" class="card">
        <div class="card-body">
          <h4 class="mb-3">Filters</h4>

          <div class="mb-3">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="e.g. logo design">
          </div>

          <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select">
              <option value="">All categories</option>
              @foreach($categories as $c)
                <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Your region <span class="text-secondary">(affects ranking)</span></label>
            <select name="region" class="form-select">
              <option value="">Any region</option>
              @foreach($regions as $r)
                <option value="{{ $r }}" @selected(request('region') === $r)>{{ $r }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Max budget (TZS)</label>
            <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="e.g. 100000">
          </div>

          <button type="submit" class="btn btn-teal w-100">Apply filters</button>
          @if(request()->hasAny(['q','category','region','max_price']))
            <a href="{{ route('gigs.index') }}" class="btn btn-link w-100 mt-1">Clear all</a>
          @endif
        </div>
      </form>
    </div>

    {{-- ── Results ─────────────────────────────────────── --}}
    <div class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">{{ $gigs->count() }} {{ Str::plural('result', $gigs->count()) }}</h3>
        <span class="text-secondary small">Sorted by best match score</span>
      </div>

      @forelse($gigs as $index => $gig)
        @php
          $p = $gig->provider; $u = $p->user;
          $isTop = $index === 0;
        @endphp
        <div class="card kh-gig-card mb-3 {{ $isTop ? 'kh-gig-card--top' : '' }}">
          <div class="card-body">
            @if($isTop)
              <span class="badge mb-2" style="background:rgba(13,148,136,.1); color:var(--kh-teal);">
                <i class="ti ti-trophy me-1"></i>Top match
              </span>
            @endif

            <div class="d-flex align-items-start gap-3">
              <span class="avatar avatar-md kh-avatar">{{ strtoupper(substr($u->name, 0, 2)) }}</span>

              <div class="flex-fill">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                  <a href="{{ route('gigs.show', $gig) }}" class="fw-bold text-dark fs-3">{{ $gig->title }}</a>
                  <span class="kh-score-badge">Score {{ round($gig->effective_score) }}</span>
                </div>
                <div class="text-secondary small mt-1">
                  {{ $u->name }} · <i class="ti ti-map-pin"></i> {{ $u->district ?? $u->region ?? 'Tanzania' }}
                  · <i class="ti ti-star-filled text-warning"></i> {{ number_format($p->avg_rating, 1) }}
                  ({{ $p->completed_jobs }} completed jobs)
                </div>
                <p class="text-secondary mt-2 mb-0">{{ Str::limit($gig->description, 140) }}</p>
              </div>

              <div class="text-end" style="min-width:110px;">
                <div class="fw-bold fs-3">TZS {{ number_format($gig->price) }}</div>
                <div class="text-secondary small">per gig</div>
                <a href="{{ route('gigs.show', $gig) }}" class="btn btn-teal btn-sm mt-2 w-100">View gig</a>
              </div>
            </div>

            {{-- Why this ranking (top result only, collapsed elsewhere) --}}
            @if($isTop)
              <div class="border-top mt-3 pt-3">
                <div class="text-secondary small mb-2 fw-medium">Why this ranking</div>
                <div class="row g-2">
                  @foreach([
                    ['Completed jobs', $p->score_jobs],
                    ['Client rating',  $p->score_rating],
                    ['Response rate',  $p->score_response],
                    ['Location',       $gig->live_location_score],
                    ['Price fit',      $p->score_price],
                  ] as [$label, $score])
                    <div class="col-6 col-md">
                      <div class="kh-factor {{ $score < 0.5 ? 'kh-factor--low' : '' }}">
                        <div class="d-flex justify-content-between">
                          <span>{{ $label }}</span><span>{{ number_format($score, 2) }}</span>
                        </div>
                        <div class="progress">
                          <div class="progress-bar" style="width: {{ $score * 100 }}%"></div>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            @endif
          </div>
        </div>
      @empty
        <div class="card">
          <div class="card-body text-center py-5">
            <i class="ti ti-search-off fs-1 text-secondary"></i>
            <h3 class="mt-3">No gigs match your search</h3>
            <p class="text-secondary">Try removing a filter or using a different keyword.</p>
            <a href="{{ route('gigs.index') }}" class="btn btn-teal">Browse all gigs</a>
          </div>
        </div>
      @endforelse
    </div>
  </div>
</div>
@endsection
