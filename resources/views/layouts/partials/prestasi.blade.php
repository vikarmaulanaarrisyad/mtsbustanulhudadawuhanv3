@php
    $prestasiList = App\Models\Post::where('post_type', 'prestasi')->orderBy('created_at', 'desc')->limit(5)->get();
@endphp

@forelse ($prestasiList as $b)
    <div class="d-flex align-items-start {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}" style="gap: 10px;">
        <span style="width: 28px; height: 28px; border-radius: 8px; background: var(--brand-gold-soft); color: var(--brand-gold); display: inline-flex; align-items: center; justify-content: center; font-size: 0.78rem; flex-shrink: 0; margin-top: 2px;">
            <i class="fas fa-trophy"></i>
        </span>
        <div style="min-width: 0;">
            <a href="{{ route('front.post_show', $b->post_slug) }}" class="text-dark font-weight-bold text-decoration-none d-block" style="font-size: 0.87rem; line-height: 1.45;">
                {{ Str::limit(strip_tags($b->post_title), 85, '...') }}
            </a>
        </div>
    </div>
@empty
    <div class="text-center py-3 text-muted small">
        <i class="fas fa-trophy fa-lg mb-2 d-block opacity-50"></i>
        Belum ada data prestasi.
    </div>
@endforelse
