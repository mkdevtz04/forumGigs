@extends('layouts.app')
@section('title', 'My gigs — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">My gigs</h2>
    <a href="{{ route('provider.gigs.create') }}" class="btn btn-teal"><i class="ti ti-plus me-1"></i> New gig</a>
  </div>

  <div class="card">
    <div class="table-responsive">
      <table class="table card-table">
        <thead><tr><th>Title</th><th>Category</th><th>Price</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @forelse($gigs as $gig)
            <tr>
              <td class="fw-medium">{{ $gig->title }}</td>
              <td>{{ $gig->category->name }}</td>
              <td>TZS {{ number_format($gig->price) }}</td>
              <td>
                <span class="badge {{ $gig->status === 'active' ? 'bg-green-lt' : 'bg-secondary-lt' }}">
                  {{ ucfirst($gig->status) }}
                </span>
              </td>
              <td class="text-end">
                <a href="{{ route('provider.gigs.edit', $gig) }}" class="btn btn-sm">Edit</a>
                <form method="POST" action="{{ route('provider.gigs.toggle', $gig) }}" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-outline-secondary">
                    {{ $gig->status === 'active' ? 'Pause' : 'Activate' }}
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-secondary py-5">
              No gigs yet — <a href="{{ route('provider.gigs.create') }}">create your first gig</a> to start receiving orders.
            </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
