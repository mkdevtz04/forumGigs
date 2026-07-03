@extends('layouts.app')
@section('title', 'Users — Admin — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-4">Users</h2>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name, email, phone…">
    </div>
    <div class="col-md-3">
      <select name="role" class="form-select">
        <option value="">All roles</option>
        @foreach(['client','provider','admin'] as $r)
          <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2"><button type="submit" class="btn btn-teal w-100">Filter</button></div>
  </form>

  <div class="card">
    <div class="table-responsive">
      <table class="table card-table">
        <thead><tr><th>Name</th><th>Role</th><th>Phone</th><th>Region</th><th>Status</th><th>Joined</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          @foreach($users as $user)
            <tr>
              <td>
                <a href="{{ route('admin.users.show', $user) }}" class="fw-medium">{{ $user->name }}</a>
                @if($user->is_verified)<i class="ti ti-rosette-discount-check" style="color:var(--kh-teal)"></i>@endif
                <div class="text-secondary small">{{ $user->email }}</div>
              </td>
              <td><span class="badge bg-secondary-lt">{{ ucfirst($user->role) }}</span></td>
              <td>{{ $user->phone }}</td>
              <td>{{ $user->region ?? '—' }}</td>
              <td>
                <span class="badge {{ $user->is_active ? 'bg-green-lt' : 'bg-red-lt' }}">
                  {{ $user->is_active ? 'Active' : 'Suspended' }}
                </span>
              </td>
              <td class="text-secondary">{{ $user->created_at->format('d M Y') }}</td>
              <td class="text-end">
                @unless($user->isAdmin())
                  <form method="POST" action="{{ route('admin.users.verify', $user) }}" class="d-inline">@csrf
                    <button class="btn btn-sm">{{ $user->is_verified ? 'Unverify' : 'Verify' }}</button>
                  </form>
                  <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="d-inline">@csrf
                    <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                      {{ $user->is_active ? 'Suspend' : 'Reactivate' }}
                    </button>
                  </form>
                @endunless
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @if($users->hasPages())<div class="card-footer">{{ $users->links() }}</div>@endif
  </div>
</div>
@endsection
