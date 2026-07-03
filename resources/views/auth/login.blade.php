@extends('layouts.app')
@section('title', 'Sign in — KaziHub')

@section('content')
<div class="kh-auth-wrap">
  <div class="container-xl">
    <div class="card kh-auth-card">
      <div class="card-body p-4">
        <h2 class="text-center mb-1">Welcome back</h2>
        <p class="text-center text-secondary mb-4">Sign in to your KaziHub account</p>

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mb-4 d-flex justify-content-between align-items-center">
            <label class="form-check mb-0">
              <input type="checkbox" name="remember" class="form-check-input">
              <span class="form-check-label">Remember me</span>
            </label>
            <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
          </div>

          <button type="submit" class="btn btn-teal w-100">Sign in</button>

          <p class="text-center text-secondary mt-3 mb-0">
            New to KaziHub? <a href="{{ route('register') }}">Create an account</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
