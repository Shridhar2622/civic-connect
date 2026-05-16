@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2>{{ $complaint->title }}</h2>
    <a href="{{ route('citizen.dashboard') }}" class="btn btn-primary" style="background: transparent; border: 1px solid var(--border-color); color: var(--text-main);">Back to Dashboard</a>
</div>

<div class="grid grid-cols-2">
    <div class="card">
        <h3>Complaint Details</h3>
        <p><strong>Category:</strong> {{ ucfirst($complaint->category) }}</p>
        <p><strong>Location:</strong> {{ $complaint->location['address'] }}</p>
        @include('partials.map')
        
        <p class="mt-4"><strong>Status:</strong> <span class="badge badge-{{ str_replace(' ', '', $complaint->status) }}">{{ $complaint->status }}</span></p>
        <p><strong>Description:</strong></p>
        <div class="content-block">{{ $complaint->description }}</div>
        
        <div class="mt-4">
            <p><strong>Overall Progress ({{ $complaint->progress }}%)</strong></p>
            <div class="progress-container">
                <div class="progress-bar" style="width: {{ $complaint->progress }}%;"></div>
            </div>
        </div>
        
        @include('partials.comments')
    </div>

    <div class="card">
        <h3>Tracking Timeline</h3>
        @include('partials.timeline')
    </div>
</div>
@endsection
