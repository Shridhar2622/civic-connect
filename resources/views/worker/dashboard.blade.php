@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2>Worker Dashboard - Assigned Tasks</h2>
</div>

<div class="grid grid-cols-2">
    @forelse($complaints as $complaint)
        <div class="card">
            <div class="flex justify-between items-center mb-4">
                <h3 style="margin: 0;">{{ $complaint->title }}</h3>
                <span class="badge badge-{{ str_replace(' ', '', $complaint->status) }}">{{ $complaint->status }}</span>
            </div>
            
            <p class="text-muted" style="margin-top: 0;">Location: {{ $complaint->location['address'] }}</p>
            
            <div class="progress-container">
                <div class="progress-bar" style="width: {{ $complaint->progress }}%;"></div>
            </div>

            <div class="mt-4">
                <a href="{{ route('worker.complaints.show', $complaint) }}" class="btn btn-primary">Update Status</a>
            </div>
        </div>
    @empty
        <div class="card text-center" style="grid-column: span 2;">
            <p>You have no assigned complaints right now.</p>
        </div>
    @endforelse
</div>
@endsection
