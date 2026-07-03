@extends('layouts.app')
@section('title', 'Categories — Admin — KaziHub')

@section('content')
<div class="container-xl py-4">
  <h2 class="mb-4">Skill categories</h2>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card">
        <div class="table-responsive">
          <table class="table card-table">
            <thead><tr><th>Category</th><th>Slug</th><th>Gigs</th><th>Status</th><th class="text-end"></th></tr></thead>
            <tbody>
              @foreach($categories as $category)
                <tr>
                  <td><i class="ti {{ $category->icon }} me-2" style="color:var(--kh-teal)"></i>{{ $category->name }}</td>
                  <td class="text-secondary">{{ $category->slug }}</td>
                  <td>{{ $category->gigs_count }}</td>
                  <td>
                    <span class="badge {{ $category->is_active ? 'bg-green-lt' : 'bg-secondary-lt' }}">
                      {{ $category->is_active ? 'Active' : 'Hidden' }}
                    </span>
                  </td>
                  <td class="text-end">
                    <form method="POST" action="{{ route('admin.categories.toggle', $category) }}" class="d-inline">@csrf
                      <button class="btn btn-sm btn-outline-secondary">{{ $category->is_active ? 'Hide' : 'Show' }}</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card"><div class="card-body">
        <h4>Add category</h4>
        <form method="POST" action="{{ route('admin.categories.store') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Digital Marketing" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label">Tabler icon <span class="text-secondary">(optional)</span></label>
            <input type="text" name="icon" class="form-control" placeholder="e.g. ti-speakerphone">
          </div>
          <button type="submit" class="btn btn-teal w-100">Add category</button>
        </form>
      </div></div>
    </div>
  </div>
</div>
@endsection
