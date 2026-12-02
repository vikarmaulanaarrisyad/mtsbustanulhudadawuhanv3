@php
    $announcementsList = App\Models\Post::where('post_type', 'announcement')->orderBy('created_at', 'desc')->limit(5)->get();
@endphp

@forelse ($announcementsList as $b)
    <div class="d-flex align-items-center {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}" style="gap: 12px;">
        <div class="agenda-date-box" style="width: 48px;">
            <div class="agenda-date-month" style="font-size: 0.62rem; padding: 2px 0;">{{ $b->created_at->format('M') }}</div>
            <div class="agenda-date-day" style="font-size: 1.05rem; padding: 4px 0;">{{ $b->created_at->format('d') }}</div>
        </div>
        <div style="min-width: 0;">
            <h6 class="mb-0" style="font-size: 0.87rem; line-height: 1.4;">
                <a href="{{ route('front.post_show', $b->post_slug) }}" class="text-dark font-weight-bold text-decoration-none">
                    {{ Str::limit(strip_tags($b->post_title), 60, '...') }}
                </a>
            </h6>
        </div>
    </div>
@empty
    <div class="text-center py-3 text-muted small">
        <i class="far fa-bell-slash fa-lg mb-2 d-block opacity-50"></i>
        Belum ada data pengumuman.
    </div>
@endforelse
