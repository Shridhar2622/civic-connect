<div class="comments-section mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
    <h4>Discussion</h4>
    
    <div style="max-height: 400px; overflow-y: auto; margin-bottom: 1.5rem; padding-right: 0.5rem;">
        @forelse($complaint->comments ?? [] as $comment)
            <div style="background-color: {{ $comment['user_role'] === 'admin' ? '#FEE2E2' : ($comment['user_role'] === 'worker' ? '#E0E7FF' : '#F3F4F6') }}; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem;">
                <div class="flex justify-between items-center mb-2">
                    <strong style="color: var(--text-main);">{{ $comment['user_name'] }} <span class="text-muted" style="font-weight: 400; font-size: 0.8rem;">({{ ucfirst($comment['user_role']) }})</span></strong>
                    <span class="text-muted" style="font-size: 0.8rem;">{{ \Carbon\Carbon::parse($comment['timestamp'])->diffForHumans() }}</span>
                </div>
                <p style="margin: 0; font-size: 0.95rem;">{{ $comment['message'] }}</p>
            </div>
        @empty
            <p class="text-muted" style="font-style: italic;">No comments yet.</p>
        @endforelse
    </div>

    @if(Auth::user()->role !== 'admin' && !in_array($complaint->status, ['Resolved', 'Closed']))
    <form method="POST" action="{{ route('complaints.comments.store', $complaint) }}">
        @csrf
        <div class="form-group mb-4">
            <textarea name="message" class="form-control" rows="2" placeholder="Add a comment or ask a question..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Post Comment</button>
    </form>
    @endif
</div>
