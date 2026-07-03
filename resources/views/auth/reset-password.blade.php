@extends('layouts.app')
@section('title', 'Reset password — KaziHub')

@section('content')
<div class="kh-auth-wrap">
  <div class="container-xl">
    <div class="card kh-auth-card">
      <div class="card-body p-4">
        <h2 class="text-center mb-1">Set a new password</h2>
        <p class="text-center text-secondary mb-4">Choose a strong password of at least 8 characters.</p>

        <form method="POST" action="{{ route('password.update') }}">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">

          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" value="{{ old('email', $email) }}"
                   class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-3">
            <label class="form-label">New password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mb-4">
            <label class="form-label">Confirm new password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-teal w-100">Reset password</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
