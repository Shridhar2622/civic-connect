@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2>Work on: {{ $complaint->title }}</h2>
    <a href="{{ route('worker.dashboard') }}" class="btn btn-primary" style="background: transparent; border: 1px solid var(--border-color); color: var(--text-main);">Back to Dashboard</a>
</div>

<div class="grid grid-cols-2">
    <div class="card">
        <h3>Complaint Details</h3>
        <p><strong>Location:</strong> {{ $complaint->location['address'] }}</p>
        @include('partials.map')
        
        <p class="mt-4"><strong>Description:</strong></p>
        <div class="content-block">{{ $complaint->description }}</div>
        
        <div class="mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
            <h4>Update Status</h4>
            
            @if(!in_array($complaint->status, ['Resolved', 'Closed']))
            <form method="POST" action="{{ route('worker.complaints.update_status', $complaint) }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">New Status</label>
                    <select name="status" class="form-control" required>
                        <option value="In Progress" {{ $complaint->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="On Hold" {{ $complaint->status == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                        <option value="Resolved" {{ $complaint->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="Closed" {{ $complaint->status == 'Closed' ? 'selected' : '' }}>Closed (Finalize)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Upload Image (Progress/Proof)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="form-group">
                    <label class="form-label">Update Message (Required)</label>
                    <textarea name="message" class="form-control" rows="3" required placeholder="Describe what you did..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Add to Timeline & Update Status</button>
            </form>
            @else
            <div style="background-color: var(--border-color); color: var(--text-main); padding: 1rem; border-radius: var(--radius); text-align: center; font-weight: 500;">
                This complaint is marked as {{ $complaint->status }} and is now finalized. No further updates can be made.
            </div>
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
