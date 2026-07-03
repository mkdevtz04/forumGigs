@extends('layouts.app')
@section('title', 'Forgot password — KaziHub')

@section('content')
<div class="kh-auth-wrap">
  <div class="container-xl">
    <div class="card kh-auth-card">
      <div class="card-body p-4">
        <h2 class="text-center mb-1">Forgot your password?</h2>
        <p class="text-center text-secondary mb-4">Enter your email and we'll send you a reset link.</p>

        <form method="POST" action="{{ route('password.email') }}">
          @csrf
          <div class="mb-4">
            <label class="form-label">Email address</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="you@example.com" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <button type="submit" class="btn btn-teal w-100">Send reset link</button>
          <p class="text-center text-secondary mt-3 mb-0">
            <a href="{{ route('login') }}">Back to sign in</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
