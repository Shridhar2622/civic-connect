<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CivicConnect - Infrastructure Complaints</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar">
        <a href="/" class="navbar-brand" style="display: flex; align-items: center; height: 32px; width: 150px; position: relative;">
            <img src="{{ asset('logo.png') }}" alt="CivicConnect Logo" style="position: absolute; top: 50%; left: 0; transform: translateY(-50%); height: 80px; width: auto; max-width: none; z-index: 10;">
        </a>
        <div class="navbar-nav">
            @auth
                <span class="nav-link" style="color: var(--text-main);">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link">Login</a>
                <a href="{{ route('register') }}" class="nav-link">Register</a>
            @endauth
        </div>
    </nav>

    @if(request()->routeIs('citizen.dashboard') || request()->routeIs('worker.dashboard') || request()->routeIs('admin.dashboard'))
        <div style="width: 100%; height: 280px; background-image: url('{{ asset('background.png') }}'); background-size: cover; background-position: center; position: relative;">
            <div style="position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.6));"></div>
            <div style="position: relative; z-index: 1; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: white; padding: 0 2rem;">
                <h1 style="margin: 0; font-size: 2.75rem; font-weight: 600; letter-spacing: -1px; text-shadow: 0 4px 6px rgba(0,0,0,0.3);">Civic Infrastructure Platform</h1>
                <p style="font-size: 1.15rem; max-width: 600px; margin-top: 0.75rem; color: #F5F5F5; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">Empowering the community to report, track, and resolve local infrastructure issues with transparency.</p>
            </div>
        </div>
    @endif

    <div class="container">
        @if(session('success'))
            <div class="card" style="background-color: var(--success); color: white; padding: 1rem; margin-bottom: 1rem;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="card" style="background-color: var(--danger); color: white; padding: 1rem; margin-bottom: 1rem;">
                {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </div>
</body>
</html>
