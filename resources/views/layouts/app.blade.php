<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'KaziHub — Digital Skills Marketplace Tanzania')</title>

  {{-- Tabler UI (Bootstrap 5 based, MIT) --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.47.0/tabler-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @stack('styles')
</head>
<body>

<header class="navbar navbar-expand-md kh-navbar sticky-top">
  <div class="container-xl">
    <a href="{{ route('home') }}" class="navbar-brand kh-brand">Kazi<span>Hub</span></a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
        <li class="nav-item"><a class="nav-link" href="{{ route('gigs.index') }}">Browse gigs</a></li>

        @guest
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Sign in</a></li>
          <li class="nav-item"><a class="btn btn-teal" href="{{ route('register') }}">Get started</a></li>
        @endguest

        @auth
          @if(auth()->user()->role === 'client')
            <li class="nav-item"><a class="nav-link" href="{{ route('client.dashboard') }}">Dashboard</a></li>
          @elseif(auth()->user()->role === 'provider')
            <li class="nav-item"><a class="nav-link" href="{{ route('provider.dashboard') }}">Dashboard</a></li>
          @elseif(auth()->user()->role === 'admin')
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
          @endif
          <li class="nav-item dropdown">
            <a href="#" class="nav-link d-flex lh-1 p-0" data-bs-toggle="dropdown">
              <span class="avatar avatar-sm kh-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <span class="dropdown-header">{{ auth()->user()->name }}</span>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">Sign out</button>
              </form>
            </div>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</header>

@if(session('success'))
  <div class="container-xl mt-3">
    <div class="alert alert-success alert-dismissible" role="alert">
      {{ session('success') }}
      <a class="btn-close" data-bs-dismiss="alert"></a>
    </div>
  </div>
@endif
@if(session('error'))
  <div class="container-xl mt-3">
    <div class="alert alert-danger alert-dismissible" role="alert">
      {{ session('error') }}
      <a class="btn-close" data-bs-dismiss="alert"></a>
    </div>
  </div>
@endif

<main>
  @yield('content')
</main>

<footer class="kh-footer">
  <div class="container-xl d-flex flex-wrap justify-content-between align-items-center py-3">
    <span class="text-secondary">© {{ date('Y') }} KaziHub — Tanzania's digital skills marketplace</span>
    <span class="d-flex gap-3">
      <a href="#" class="text-secondary">About</a>
      <a href="#" class="text-secondary">Help</a>
      <a href="#" class="text-secondary">Privacy</a>
    </span>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
@stack('scripts')
</body>
</html>
