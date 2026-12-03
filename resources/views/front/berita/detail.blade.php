@extends('layouts.front')

@section('title', strip_tags($post->post_title))

@section('content')
    @php
        $heroImg = $post->post_image ? Storage::url($post->post_image) : null;
        $plainBody = trim(strip_tags($post->post_content ?? ''));
        $wordCount = str_word_count($plainBody);
        $readMinutes = max(1, (int) ceil($wordCount / 200));
        $authorName = $post->user->name ?? 'Tim Humas Madrasah';
        $schoolName = $setting->company_name ?? 'MTs Bustanul Huda Dawuhan';
        $shareUrl = url()->current();
        $shareTitle = strip_tags($post->post_title);
        $sidebarCategories = \App\Models\Category::withCount('posts')->orderByDesc('posts_count')->take(8)->get();
    @endphp

    {{-- Editorial Hero Header --}}
    <section class="page-hero {{ $heroImg ? 'page-hero-with-bg' : '' }}" @if($heroImg) style="background-image: url('{{ $heroImg }}');" @endif>
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <a href="{{ route('front.berita') }}">Berita</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Detail Artikel</span>
            </div>

            @if ($post->categories->isNotEmpty())
                <div class="d-flex flex-wrap justify-content-center mb-3" style="gap: 8px;">
                    @foreach ($post->categories as $cat)
                        <a href="{{ route('front.berita', ['category' => $cat->category_slug]) }}"
                           class="badge px-3 py-2 rounded-pill text-decoration-none"
                           style="background: rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.45); color: #fde68a; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.04em;">
                            <i class="fas fa-folder-open mr-1"></i> {{ $cat->category_name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="mx-auto" style="max-width: 880px;">
                <h1 class="mb-4">{!! $post->post_title !!}</h1>

                <div class="detail-hero-meta">
                    <span><i class="fas fa-user-edit mr-1 text-warning"></i> {{ $authorName }}</span>
                    <span><i class="far fa-calendar-alt mr-1 text-warning"></i> {{ $post->created_at->translatedFormat('d F Y') }}</span>
                    <span><i class="far fa-clock mr-1 text-warning"></i> {{ $readMinutes }} menit baca</span>
                    <span><i class="far fa-comments mr-1 text-warning"></i> {{ $post->comments->count() }} Komentar</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Main 2-Column Editorial Content --}}
    <div class="container content-overlap-wrap">
        <div class="row">
            {{-- Left Column: Article Content & Discussion --}}
            <div class="col-lg-8 mb-5 mb-lg-0">
                <article class="editorial-card mb-4">
                    <div class="p-4 p-md-5">
                        {{-- Reader Comfort Toolbar --}}
                        <div class="reader-toolbar no-print">
                            <div class="reader-tool-group">
                                <span class="small font-weight-bold text-muted mr-1">Ukuran Teks:</span>
                                <button type="button" class="reader-tool-btn" data-font-size="0.96rem" title="Perkecil Teks">A-</button>
                                <button type="button" class="reader-tool-btn is-active" data-font-size="1.04rem" title="Ukuran Normal">A</button>
                                <button type="button" class="reader-tool-btn" data-font-size="1.16rem" title="Perbesar Teks">A+</button>
                            </div>
                            <div class="reader-tool-group">
                                <button type="button" class="reader-tool-btn" id="copyArticleLinkTop">
                                    <i class="fas fa-link"></i> <span>Salin Tautan</span>
                                </button>
                                <button type="button" class="reader-tool-btn" onclick="window.print()">
                                    <i class="fas fa-print"></i> <span class="d-none d-sm-inline">Cetak</span>
                                </button>
                            </div>
                        </div>

                        {{-- Featured Image with Zoom Lightbox --}}
                        @if ($post->post_image)
                            <a href="{{ Storage::url($post->post_image) }}"
                               class="glightbox detail-featured-wrap"
                               data-gallery="post-detail"
                               data-title="{{ $shareTitle }}">
                                <img src="{{ Storage::url($post->post_image) }}" alt="{{ $shareTitle }}">
                                <span class="detail-zoom-hint no-print">
                                    <i class="fas fa-search-plus"></i> Perbesar Gambar
                                </span>
                            </a>
                        @endif

                        {{-- Editorial Body --}}
                        <div class="editorial-prose" id="articleProse">
                            {!! $post->post_content !!}
                        </div>

                        {{-- Tags Strip --}}
                        @if ($post->tags && $post->tags->isNotEmpty())
                            <div class="mt-4 pt-4 border-top d-flex flex-wrap align-items-center" style="gap: 8px;">
                                <span class="small font-weight-bold text-muted mr-1"><i class="fas fa-tags mr-1"></i> Tag:</span>
                                @foreach ($post->tags as $tag)
                                    <span class="tag-chip">#{{ $tag->tag_name ?? $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Author Editorial Box --}}
                        <div class="author-bio-card">
                            <div class="author-bio-avatar">
                                {{ strtoupper(substr($authorName, 0, 1)) }}
                            </div>
                            <div>
                                <div class="small font-weight-bold text-uppercase" style="color: var(--brand-primary); letter-spacing: 0.06em;">
                                    Redaksi & Kontributor
                                </div>
                                <h6 class="font-weight-bold mb-1 text-dark">{{ $authorName }}</h6>
                                <p class="small text-muted mb-0">
                                    Dipublikasikan pada {{ $post->created_at->translatedFormat('l, d F Y') }} pukul {{ $post->created_at->format('H:i') }} WIB di portal resmi {{ $schoolName }}.
                                </p>
                            </div>
                        </div>

                        {{-- Share & Back Bar --}}
                        <div class="mt-4 pt-4 border-top d-flex flex-wrap align-items-center justify-content-between no-print" style="gap: 14px;">
                            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                <span class="font-weight-bold small text-muted mr-1">Bagikan:</span>
                                <a href="https://api.whatsapp.com/send?text={{ urlencode($shareTitle . ' — ' . $shareUrl) }}"
                                   target="_blank" rel="noopener" class="share-pill-btn share-wa" title="Bagikan ke WhatsApp" aria-label="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                                   target="_blank" rel="noopener" class="share-pill-btn share-fb" title="Bagikan ke Facebook" aria-label="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($shareTitle) }}&url={{ urlencode($shareUrl) }}"
                                   target="_blank" rel="noopener" class="share-pill-btn share-x" title="Bagikan ke X" aria-label="X">
                                    <i class="fab fa-x-twitter"></i>
                                </a>
                                <a href="https://t.me/share/url?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareTitle) }}"
                                   target="_blank" rel="noopener" class="share-pill-btn share-tg" title="Bagikan ke Telegram" aria-label="Telegram">
                                    <i class="fab fa-telegram-plane"></i>
                                </a>
                                <button type="button" class="share-pill-btn share-copy" id="copyArticleLinkBottom" title="Salin Tautan" aria-label="Salin Tautan">
                                    <i class="fas fa-link"></i>
                                </button>
                            </div>

                            <a href="{{ route('front.berita') }}" class="btn-brand-outline" style="padding: 8px 20px; font-size: 0.85rem;">
                                <i class="fas fa-arrow-left"></i> Daftar Berita
                            </a>
                        </div>
                    </div>
                </article>

                {{-- Comments & Discussion Card --}}
                <section class="editorial-card p-4 p-md-5 no-print">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h4 class="font-weight-bold mb-1">
                                <i class="far fa-comments mr-2" style="color: var(--brand-primary);"></i>Diskusi & Komentar
                            </h4>
                            <p class="text-muted small mb-0">Sampaikan tanggapan atau pertanyaan Anda dengan bahasa yang santun.</p>
                        </div>
                        <span class="section-eyebrow mb-0">{{ $post->comments->count() }} Komentar</span>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success border-0 rounded-lg mb-4 d-flex align-items-center" style="gap: 10px;">
                            <i class="fas fa-check-circle"></i>
                            <span class="small font-weight-semibold">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('post.comment', $post->id) }}" method="POST" class="mb-4 p-4 rounded-lg"
                          style="background: var(--surface-page); border: 1px solid var(--border-color);">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="comment" class="small font-weight-bold text-dark">Tulis Tanggapan Anda</label>
                            <textarea id="comment" name="comment" class="form-control form-control-modern" rows="3"
                                      placeholder="Bagikan pendapat atau pertanyaan Anda terkait berita ini..." required></textarea>
                        </div>
                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 10px;">
                            <small class="text-muted">Komentar akan langsung tampil di bawah artikel ini.</small>
                            <button type="submit" class="btn-brand" style="padding: 9px 22px; font-size: 0.88rem;">
                                <i class="fas fa-paper-plane"></i> Kirim Komentar
                            </button>
                        </div>
                    </form>

                    <div id="comment-list">
                        @forelse ($post->comments->sortByDesc('created_at')->take(15) as $comment)
                            <div class="comment-item-card">
                                <div class="author-avatar" style="width: 42px; height: 42px; font-size: 0.95rem;">
                                    {{ strtoupper(substr($comment->user->name ?? 'P', 0, 1)) }}
                                </div>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-1" style="gap: 6px;">
                                        <span class="font-weight-bold text-dark small">{{ $comment->user->name ?? 'Pengunjung' }}</span>
                                        <small class="text-muted"><i class="far fa-clock mr-1"></i>{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0 text-secondary" style="font-size: 0.93rem; line-height: 1.65;">{{ $comment->comment }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state-box py-4">
                                <div class="empty-state-icon" style="width: 52px; height: 52px; font-size: 1.3rem;">
                                    <i class="far fa-comment-dots"></i>
                                </div>
                                <h6 class="font-weight-bold mb-1">Belum Ada Komentar</h6>
                                <p class="text-muted small mb-0">Jadilah yang pertama memberikan tanggapan untuk artikel ini.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- Right Column: Sticky Institutional Sidebar --}}
            <aside class="col-lg-4 no-print">
                <div class="detail-sidebar-sticky">
                    {{-- PPDB & Quick Service CTA --}}
                    <div class="sidebar-cta-card">
                        <div class="sidebar-cta-inner">
                            <span class="badge px-3 py-1 rounded-pill mb-2" style="background: rgba(245, 158, 11, 0.22); color: #fde68a; font-size: 0.72rem; letter-spacing: 0.06em;">
                                LAYANAN DIGITAL
                            </span>
                            <h5 class="text-white font-weight-bold mb-2">PPDB Online {{ $schoolName }}</h5>
                            <p class="small mb-3" style="color: rgba(255,255,255,0.82); line-height: 1.6;">
                                Pendaftaran siswa baru, pemantauan kuota real-time, dan pengecekan status berkas kini dapat diakses langsung secara online.
                            </p>
                            <div class="d-flex flex-column" style="gap: 8px;">
                                <a href="{{ route('register') }}" class="btn-gold btn-block" style="padding: 10px 18px; font-size: 0.86rem;">
                                    <i class="fas fa-user-plus"></i> Daftar PPDB Sekarang
                                </a>
                                <a href="{{ route('front.ppdb_monitoring') }}" class="btn-hero-glass btn-block" style="padding: 9px 18px; font-size: 0.84rem;">
                                    <i class="fas fa-chart-line"></i> Monitoring Seleksi
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Latest News --}}
                    <div class="sidebar-card">
                        <div class="sidebar-header">
                            <i class="fas fa-newspaper"></i>
                            <span>Berita Terbaru</span>
                        </div>
                        <div class="sidebar-body sidebar-list-scroll">
                            @include('layouts.partials.breaking-news')
                        </div>
                    </div>

                    {{-- Announcements --}}
                    <div class="sidebar-card">
                        <div class="sidebar-header">
                            <i class="fas fa-bullhorn"></i>
                            <span>Pengumuman</span>
                        </div>
                        <div class="sidebar-body sidebar-list-scroll">
                            @include('layouts.partials.announcements')
                        </div>
                    </div>

                    {{-- Categories --}}
                    @if ($sidebarCategories->isNotEmpty())
                        <div class="sidebar-card">
                            <div class="sidebar-header">
                                <i class="fas fa-folder"></i>
                                <span>Kategori Berita</span>
                            </div>
                            <div class="sidebar-body">
                                <div class="d-flex flex-wrap" style="gap: 8px;">
                                    @foreach ($sidebarCategories as $cat)
                                        <a href="{{ route('front.berita', ['category' => $cat->category_slug]) }}" class="tag-chip">
                                            {{ $cat->category_name }}
                                            <span class="badge badge-pill" style="background: rgba(11,110,94,0.12); color: var(--brand-primary);">{{ $cat->posts_count }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </aside>
        </div>

        {{-- Related Articles Full-Width Section --}}
        @if (($related ?? collect())->isNotEmpty())
            <section class="mt-5 pt-4 border-top no-print">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4" style="gap: 12px;">
                    <div>
                        <span class="section-eyebrow mb-1"><i class="fas fa-layer-group"></i> Bacaan Lainnya</span>
                        <h3 class="font-weight-bold mb-0">Berita Terkait</h3>
                    </div>
                    <a href="{{ route('front.berita') }}" class="read-more-link">
                        Lihat Semua Berita <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="row">
                    @foreach ($related->take(3) as $rel)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <article class="news-card">
                                <a href="{{ route('front.post_show', $rel->post_slug) }}" class="news-card-media d-block" style="height: 195px;">
                                    <span class="news-date-pill">
                                        <i class="far fa-calendar-alt"></i> {{ $rel->created_at->format('d M Y') }}
                                    </span>
                                    <img src="{{ $rel->post_image ? Storage::url($rel->post_image) : asset('images/no-image.png') }}" alt="{{ strip_tags($rel->post_title) }}">
                                </a>
                                <div class="news-card-body">
                                    <h5 class="news-card-title mb-2">
                                        <a href="{{ route('front.post_show', $rel->post_slug) }}">
                                            {{ Str::limit(strip_tags($rel->post_title), 68) }}
                                        </a>
                                    </h5>
                                    <p class="news-card-excerpt mb-3">
                                        {{ Str::limit(strip_tags($rel->post_content), 95, '...') }}
                                    </p>
                                    <div class="news-card-footer">
                                        <small class="text-muted">{{ $rel->user->name ?? 'Admin' }}</small>
                                        <a href="{{ route('front.post_show', $rel->post_slug) }}" class="read-more-link">
                                            Baca <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Lightbox for featured image
            if (typeof GLightbox !== 'undefined') {
                GLightbox({ selector: '.glightbox' });
            }

            // Reader font size switcher
            const prose = document.getElementById('articleProse');
            const sizeBtns = document.querySelectorAll('[data-font-size]');
            sizeBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    sizeBtns.forEach(function (b) { b.classList.remove('is-active'); });
                    this.classList.add('is-active');
                    if (prose) {
                        prose.style.fontSize = this.getAttribute('data-font-size');
                    }
                });
            });

            // Copy link feedback
            function copyCurrentUrl(btn) {
                if (!navigator.clipboard) return;
                navigator.clipboard.writeText(window.location.href).then(function () {
                    const originalHtml = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-check"></i>' + (btn.querySelector('span') ? ' <span>Tersalin!</span>' : '');
                    btn.classList.add('is-active');
                    setTimeout(function () {
                        btn.innerHTML = originalHtml;
                        btn.classList.remove('is-active');
                    }, 2000);
                });
            }

            document.getElementById('copyArticleLinkTop')?.addEventListener('click', function () { copyCurrentUrl(this); });
            document.getElementById('copyArticleLinkBottom')?.addEventListener('click', function () { copyCurrentUrl(this); });
        });
    </script>
@endpush
