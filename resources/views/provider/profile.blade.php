@extends('layouts.app')
@section('title', 'Profile settings — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="row justify-content-center"><div class="col-lg-7">
    <h2 class="mb-4">Profile settings</h2>
    <div class="card"><div class="card-body">
      <form method="POST" action="{{ route('provider.profile.update') }}">
        @csrf @method('PUT')

        <div class="mb-3">
          <label class="form-label">Bio</label>
          <textarea name="bio" rows="4" class="form-control" maxlength="1000"
                    placeholder="Tell clients about your experience and skills…">{{ old('bio', $profile->bio) }}</textarea>
        </div>

        <div class="row">
          <div class="col-6 mb-3">
            <label class="form-label">Region</label>
            <select name="region" class="form-select">
              <option value="">Select region</option>
              @foreach(['Dar es Salaam','Mbeya','Arusha','Dodoma','Mwanza','Zanzibar','Morogoro','Tanga','Kilimanjaro'] as $r)
                <option value="{{ $r }}" @selected(old('region', auth()->user()->region) === $r)>{{ $r }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-6 mb-3">
            <label class="form-label">District</label>
            <input type="text" name="district" value="{{ old('district', auth()->user()->district) }}" class="form-control">
          </div>
        </div>
        <small class="form-hint d-block mb-3">Your location affects your ranking for nearby client searches.</small>

        <button type="submit" class="btn btn-teal w-100">Save profile</button>
      </form>
    </div></div>
  </div></div>
</div>
@endsection
