<div class="timeline">
    @foreach($complaint->timeline ?? [] as $update)
    <div class="timeline-item">
        <div class="timeline-dot"></div>
        <div class="timeline-content">
            <div class="timeline-header">
                <span class="timeline-status">{{ $update['status'] }}</span>
                <span class="timeline-date">{{ \Carbon\Carbon::parse($update['timestamp'])->diffForHumans() }}</span>
            </div>
            <p style="margin: 0;">{{ $update['message'] }}</p>
            <p style="margin-top: 0.5rem; font-size: 0.75rem; color: var(--text-muted);">Updated by: {{ $update['updated_by'] }}</p>
            
            @if(!empty($update['images']))
                <div class="mt-4 flex" style="gap: 1rem; flex-wrap: wrap;">
                    @foreach($update['images'] as $img)
                        <img src="{{ asset($img) }}" alt="Timeline Image" style="max-width: 200px; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    @endforeach
</div>
