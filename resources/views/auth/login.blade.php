@extends('layouts.auth')

@section('content')
<h2 class="auth-header-text">Welcome Back</h2>
<p class="auth-sub-text">Sign in to the Civic-Connect portal to continue.</p>

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group" style="margin-bottom: 1.5rem;">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
        @error('email')
            <div style="color: #DC2626; font-size: 0.8rem; margin-top: 0.5rem; font-weight: 500;">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group" style="margin-bottom: 2rem;">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required placeholder="••••••••">
    </div>
    
    <button type="submit" class="btn btn-primary">Secure Login</button>
</form>

<div style="margin-top: 2rem; text-align: center; font-size: 0.95rem;">
    <span style="color: #64748B;">Don't have an account?</span>
    <a href="{{ route('register') }}" style="color: #1E3A8A; font-weight: 600; text-decoration: none; margin-left: 0.25rem;">Create account</a>
</div>
@endsection
