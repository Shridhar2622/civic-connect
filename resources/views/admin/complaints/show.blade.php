@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2>Manage: {{ $complaint->title }}</h2>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary" style="background: transparent; border: 1px solid var(--border-color); color: var(--text-main);">Back to Dashboard</a>
</div>

<div class="grid grid-cols-2">
    <div class="card">
        <h3>Details</h3>
        <p><strong>Citizen:</strong> {{ $complaint->user->name ?? 'Unknown' }}</p>
        <p><strong>Location:</strong> {{ $complaint->location['address'] }}</p>
        @include('partials.map')
        <p class="mt-4"><strong>Current Status:</strong> <span class="badge badge-{{ str_replace(' ', '', $complaint->status) }}">{{ $complaint->status }}</span></p>
        
        <div class="mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
            <h4>Admin Actions</h4>
            
            @if($complaint->status === 'Reported')
                <form method="POST" action="{{ route('admin.complaints.verify', $complaint) }}" class="mb-4">
                    @csrf
                    <p class="text-muted" style="font-size: 0.875rem;">Verify this complaint to approve its legitimacy and allow assignment.</p>
                    <button type="submit" class="btn btn-primary" style="background-color: var(--success);">Verify Complaint</button>
                </form>
            @endif

            @if($complaint->status === 'Verified' || $complaint->status === 'Assigned')
                <div style="background-color: var(--bg-color); padding: 1.5rem; border-radius: var(--radius-sm); border: 1px solid var(--border-color); margin-bottom: 1.5rem;">
                    @if($complaint->assigned_to)
                        @php
                            $assignedWorker = $workers->firstWhere('_id', $complaint->assigned_to);
                        @endphp
                        <p style="margin-top: 0; margin-bottom: 1rem; font-weight: 500; color: var(--status-resolved);">
                            ✓ Currently assigned to: <strong>{{ $assignedWorker ? $assignedWorker->name : 'Unknown Worker' }}</strong>
                        </p>
                    @endif
                    <form method="POST" action="{{ route('admin.complaints.assign', $complaint) }}" style="margin: 0;">
                        @csrf
                        <div class="form-group" style="margin-bottom: 1rem;">
                            <label class="form-label">{{ $complaint->assigned_to ? 'Reassign to another Worker' : 'Assign to Worker' }}</label>
                            <select name="worker_id" class="form-control" required>
                                <option value="">Select a worker...</option>
                                @foreach($workers as $worker)
                                    <option value="{{ $worker->_id }}" {{ $complaint->assigned_to == $worker->_id ? 'selected' : '' }}>
                                        {{ $worker->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ $complaint->assigned_to ? 'Update Assignment' : 'Assign Worker' }}</button>
                    </form>
                </div>
            @endif
            
            @if(in_array($complaint->status, ['In Progress', 'On Hold', 'Resolved', 'Closed']))
                <p class="text-muted">This complaint is currently being handled by worker. Status changes can only be made by the assigned worker.</p>
            @endif
        </div>
        
        @include('partials.comments')
    </div>

    <div class="card">
        <h3>Tracking Timeline</h3>
        @include('partials.timeline')
    </div>
</div>
@endsection
