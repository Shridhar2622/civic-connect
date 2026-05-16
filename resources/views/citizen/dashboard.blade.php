@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2>My Complaints</h2>
    <a href="{{ route('citizen.complaints.create') }}" class="btn btn-primary">Report New Issue</a>
</div>

<div class="grid grid-cols-2">
    @forelse($complaints as $complaint)
        <div class="card">
            <div class="flex justify-between items-center mb-4">
                <h3 style="margin: 0;">{{ $complaint->title }}</h3>
                <span class="badge badge-{{ str_replace(' ', '', $complaint->status) }}">{{ $complaint->status }}</span>
            </div>
            
            <p class="text-muted" style="margin-top: 0;">Category: {{ ucfirst($complaint->category) }}</p>
            <p>{{ Str::limit($complaint->description, 100) }}</p>
            
            <div class="progress-container">
                <div class="progress-bar" style="width: {{ $complaint->progress }}%;"></div>
            </div>
            <div class="flex justify-between" style="font-size: 0.875rem; color: var(--text-muted);">
                <span>Progress</span>
                <span>{{ $complaint->progress }}%</span>
            </div>

            <div class="mt-4">
                <a href="{{ route('citizen.complaints.show', $complaint) }}" class="btn btn-primary" style="background-color: var(--bg-color); color: var(--text-main); border: 1px solid var(--border-color);">View Details</a>
            </div>
        </div>
    @empty
        <div class="card text-center" style="grid-column: span 2;">
            <p>You haven't reported any complaints yet.</p>
        </div>
    @endforelse
</div>
@endsection
