@extends('layouts.auth')

@section('content')
<h2 class="auth-header-text">Create an Account</h2>
<p class="auth-sub-text">Join Civic-Connect to report and track infrastructure issues.</p>

<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="form-group" style="margin-bottom: 1.25rem;">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="John Doe">
        @error('name')<div style="color: #DC2626; font-size: 0.8rem; margin-top: 0.5rem; font-weight: 500;">{{ $message }}</div>@enderror
    </div>

    <div class="form-group" style="margin-bottom: 1.25rem;">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="name@example.com">
        @error('email')<div style="color: #DC2626; font-size: 0.8rem; margin-top: 0.5rem; font-weight: 500;">{{ $message }}</div>@enderror
    </div>
    
    <div class="form-group" style="margin-bottom: 1.25rem;">
        <label class="form-label">Role</label>
        <select name="role" class="form-control" required>
            <option value="citizen">Citizen (Report Issues)</option>
            <option value="worker">Worker (Resolve Issues)</option>
            <option value="admin">Admin (Manage Platform)</option>
        </select>
    </div>

    <div class="form-group" style="margin-bottom: 1.25rem;">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required placeholder="••••••••">
        @error('password')<div style="color: #DC2626; font-size: 0.8rem; margin-top: 0.5rem; font-weight: 500;">{{ $message }}</div>@enderror
    </div>

    <div class="form-group" style="margin-bottom: 2rem;">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required placeholder="••••••••">
    </div>
    
    <button type="submit" class="btn btn-primary">Create Account</button>
</form>

<div style="margin-top: 2rem; text-align: center; font-size: 0.95rem;">
    <span style="color: #64748B;">Already have an account?</span>
    <a href="{{ route('login') }}" style="color: #1E3A8A; font-weight: 600; text-decoration: none; margin-left: 0.25rem;">Sign In</a>
</div>
@endsection
