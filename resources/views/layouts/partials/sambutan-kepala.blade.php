@php
    $sambutan = App\Models\WelcomeMessage::first();
    $sambutanImg = ($sambutan && $sambutan->path_image && Storage::disk('public')->exists($sambutan->path_image))
        ? Storage::url($sambutan->path_image)
        : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=300&auto=format&fit=crop';
@endphp

<div class="kepala-card">
    <div class="kepala-header">
        <i class="fas fa-user-tie"></i>
        <span>Sambutan Kepala Madrasah</span>
    </div>

    <div class="kepala-body">
        <div class="kepala-profile">
            <img src="{{ $sambutanImg }}" alt="Kepala Madrasah">
            <div class="kepala-info">
                <h6>{{ $sambutan->name ?? 'Kepala Madrasah' }}</h6>
                <small>Kepala Madrasah</small>
            </div>
        </div>

        @if ($sambutan && $sambutan->content)
            <div class="kepala-sambutan">
                {!! $sambutan->content !!}
            </div>
        @else
            <p class="text-muted small mb-0">Belum ada sambutan tersedia.</p>
        @endif
    </div>
</div>
