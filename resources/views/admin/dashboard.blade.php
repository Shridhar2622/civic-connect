@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2>Admin Dashboard - Overview</h2>
</div>

<div class="grid grid-cols-2" style="grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem;">
    <div class="card" style="margin-bottom: 0; text-align: center; border-bottom: 4px solid var(--primary); padding: 1.5rem;">
        <h3 style="margin: 0; font-size: 2.5rem; color: var(--primary);">{{ $stats['total'] }}</h3>
        <p class="text-muted" style="margin: 0; font-weight: 500; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">Total</p>
    </div>
    <div class="card" style="margin-bottom: 0; text-align: center; border-bottom: 4px solid var(--status-progress); padding: 1.5rem;">
        <h3 style="margin: 0; font-size: 2.5rem; color: var(--status-progress);">{{ $stats['pending'] }}</h3>
        <p class="text-muted" style="margin: 0; font-weight: 500; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">Pending</p>
    </div>
    <div class="card" style="margin-bottom: 0; text-align: center; border-bottom: 4px solid var(--status-verified); padding: 1.5rem;">
        <h3 style="margin: 0; font-size: 2.5rem; color: var(--status-verified);">{{ $stats['in_progress'] }}</h3>
        <p class="text-muted" style="margin: 0; font-weight: 500; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">In Progress</p>
    </div>
    <div class="card" style="margin-bottom: 0; text-align: center; border-bottom: 4px solid var(--status-resolved); padding: 1.5rem;">
        <h3 style="margin: 0; font-size: 2.5rem; color: var(--status-resolved);">{{ $stats['resolved'] }}</h3>
        <p class="text-muted" style="margin: 0; font-weight: 500; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">Resolved</p>
    </div>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead style="background-color: var(--bg-color); border-bottom: 1px solid var(--border-color);">
            <tr>
                <th style="padding: 1rem;">Title</th>
                <th style="padding: 1rem;">Category</th>
                <th style="padding: 1rem;">Status</th>
                <th style="padding: 1rem;">Citizen</th>
                <th style="padding: 1rem;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($complaints as $complaint)
            <tr style="border-bottom: 1px solid var(--border-color);">
                <td style="padding: 1rem;">{{ $complaint->title }}</td>
                <td style="padding: 1rem;">{{ ucfirst($complaint->category) }}</td>
                <td style="padding: 1rem;"><span class="badge badge-{{ str_replace(' ', '', $complaint->status) }}">{{ $complaint->status }}</span></td>
                <td style="padding: 1rem;">{{ $complaint->user->name ?? 'Unknown' }}</td>
                <td style="padding: 1rem;">
                    <a href="{{ route('admin.complaints.show', $complaint) }}" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Manage</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($complaints->isEmpty())
        <div style="padding: 2rem; text-align: center;">No complaints reported yet.</div>
    @endif
</div>
@endsection
