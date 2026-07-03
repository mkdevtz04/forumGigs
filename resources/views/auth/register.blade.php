@extends('layouts.app')
@section('title', 'Create account — KaziHub')

@section('content')
<div class="kh-auth-wrap">
  <div class="container-xl">
    <div class="card kh-auth-card">
      <div class="card-body p-4">
        <h2 class="text-center mb-1">Create your account</h2>
        <p class="text-center text-secondary mb-4">Join Tanzania's transparent skills marketplace</p>

        <form method="POST" action="{{ route('register') }}">
          @csrf

          {{-- Role selector --}}
          <div class="mb-4">
            <label class="form-label">I want to…</label>
            <div class="kh-role-selector">
              <div class="kh-role-option">
                <input type="radio" name="role" value="client" id="role-client" @checked(old('role', 'client') === 'client')>
                <label for="role-client">
                  <i class="ti ti-shopping-cart"></i>
                  <div class="t">Hire talent</div>
                  <div class="d">I need digital services</div>
                </label>
              </div>
              <div class="kh-role-option">
                <input type="radio" name="role" value="provider" id="role-provider" @checked(old('role') === 'provider')>
                <label for="role-provider">
                  <i class="ti ti-briefcase"></i>
                  <div class="t">Offer skills</div>
                  <div class="d">I'm a freelancer</div>
                </label>
              </div>
            </div>
            @error('role')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Full name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Neema Joseph" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Phone number</label>
            <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="+2557XXXXXXXX" required>
            <small class="form-hint">Used for mobile money payments and SMS notifications.</small>
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="row">
            <div class="col-6 mb-3">
              <label class="form-label">Region</label>
              <select name="region" class="form-select">
                <option value="">Select region</option>
                @foreach(['Dar es Salaam','Mbeya','Arusha','Dodoma','Mwanza','Zanzibar','Morogoro','Tanga','Kilimanjaro'] as $r)
                  <option value="{{ $r }}" @selected(old('region') === $r)>{{ $r }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-6 mb-3">
              <label class="form-label">District <span class="text-secondary">(optional)</span></label>
              <input type="text" name="district" value="{{ old('district') }}" class="form-control" placeholder="e.g. Kinondoni">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-4">
            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-teal w-100">Create account</button>

          <p class="text-center text-secondary mt-3 mb-0">
            Already have an account? <a href="{{ route('login') }}">Sign in</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
