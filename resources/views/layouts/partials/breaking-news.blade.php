@php
    $breakingNews = App\Models\Post::where('post_type', 'post')->orderBy('created_at', 'desc')->limit(5)->get();
@endphp

@forelse ($breakingNews as $b)
    <div class="d-flex align-items-center {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}" style="gap: 12px;">
        @php
            $thumb = $b->post_image ? Storage::url($b->post_image) : asset('images/no-image.png');
        @endphp
        <img src="{{ $thumb }}" alt="{{ strip_tags($b->post_title) }}"
             style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px; flex-shrink: 0;">
        <div style="min-width: 0;">
            <h6 class="mb-1" style="font-size: 0.87rem; line-height: 1.4;">
                <a href="{{ route('front.post_show', $b->post_slug) }}" class="text-dark font-weight-bold text-decoration-none">
                    {{ Str::limit(strip_tags($b->post_title), 58, '...') }}
                </a>
            </h6>
            <small class="text-muted">
                <i class="far fa-calendar-alt mr-1"></i> {{ $b->created_at->format('d M Y') }}
            </small>
        </div>
    </div>
@empty
    <div class="text-center py-3 text-muted small">
        <i class="far fa-newspaper fa-lg mb-2 d-block opacity-50"></i>
        Belum ada berita terbaru.
    </div>
@endforelse
