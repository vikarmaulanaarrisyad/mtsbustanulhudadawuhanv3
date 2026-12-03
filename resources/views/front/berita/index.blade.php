@extends('layouts.front')

@section('title', isset($category) && $category ? 'Berita: ' . $category->category_name : 'Berita & Informasi')

@push('css')
    <style>
        .berita-filter-panel {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-md);
            margin-bottom: 36px;
        }

        .berita-search-box {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .berita-search-input-wrap {
            position: relative;
            flex: 1;
        }

        .berita-search-input-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-subtle);
            pointer-events: none;
        }

        .berita-search-input-wrap input {
            padding-left: 44px;
        }

        .category-filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--border-light);
        }

        .cat-pill-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 15px;
            border-radius: 99px;
            background: var(--surface-page);
            border: 1px solid var(--border-color);
            color: var(--ink-secondary);
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none !important;
            transition: var(--transition-base);
        }

        .cat-pill-link:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: var(--brand-soft);
        }

        .cat-pill-link.is-active {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(11, 110, 94, 0.22);
        }

        .cat-pill-count {
            font-size: 0.72rem;
            padding: 1px 7px;
            border-radius: 99px;
            background: rgba(15, 23, 42, 0.08);
        }

        .cat-pill-link.is-active .cat-pill-count {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        @media (max-width: 575.98px) {
            .berita-search-box {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $bannerBg = !empty($setting->path_breadcrumb) ? asset('storage/' . $setting->path_breadcrumb) : null;
        $activeSearch = $search ?? request('q', '');
        $allCategories = $categories ?? \App\Models\Category::withCount('posts')->orderBy('category_name')->get();
    @endphp

    <section class="page-hero {{ $bannerBg ? 'page-hero-with-bg' : '' }}" @if($bannerBg) style="background-image: url('{{ $bannerBg }}');" @endif>
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                @if (isset($category) && $category)
                    <a href="{{ route('front.berita') }}">Berita</a>
                    <span class="sep"><i class="fas fa-chevron-right"></i></span>
                    <span class="current">{{ $category->category_name }}</span>
                @else
                    <span class="current">Berita & Informasi</span>
                @endif
            </div>
            <h1>{{ isset($category) && $category ? $category->category_name : 'Berita & Informasi Sekolah' }}</h1>
            <p class="hero-desc">
                Ikuti perkembangan kegiatan, pengumuman akademik, dan artikel edukatif terbaru dari lingkungan madrasah kami.
            </p>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        {{-- Search & Category Filter Panel --}}
        <div class="berita-filter-panel">
            <form action="{{ route('front.berita') }}" method="GET">
                @if (isset($category) && $category)
                    <input type="hidden" name="category" value="{{ $category->category_slug }}">
                @endif
                <div class="berita-search-box">
                    <div class="berita-search-input-wrap">
                        <i class="fas fa-search"></i>
                        <input type="text"
                               name="q"
                               value="{{ $activeSearch }}"
                               class="form-control form-control-modern"
                               placeholder="Cari judul berita, pengumuman, atau topik kegiatan...">
                    </div>
                    <button type="submit" class="btn-brand" style="padding: 12px 26px;">
                        <i class="fas fa-search"></i> Cari Berita
                    </button>
                    @if ($activeSearch !== '' || (isset($category) && $category))
                        <a href="{{ route('front.berita') }}" class="btn btn-outline-secondary rounded-pill font-weight-bold" style="padding: 11px 18px; font-size: 0.88rem;">
                            <i class="fas fa-times mr-1"></i> Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($allCategories->isNotEmpty())
                <div class="category-filter-pills">
                    <a href="{{ route('front.berita', $activeSearch !== '' ? ['q' => $activeSearch] : []) }}"
                       class="cat-pill-link {{ !(isset($category) && $category) ? 'is-active' : '' }}">
                        <i class="fas fa-th-large"></i>
                        <span>Semua Kategori</span>
                    </a>
                    @foreach ($allCategories as $cat)
                        <a href="{{ route('front.berita', array_filter(['category' => $cat->category_slug, 'q' => $activeSearch])) }}"
                           class="cat-pill-link {{ isset($category) && $category && $category->id === $cat->id ? 'is-active' : '' }}">
                            <span>{{ $cat->category_name }}</span>
                            <span class="cat-pill-count">{{ $cat->posts_count }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Active Search Feedback --}}
        @if ($activeSearch !== '' || (isset($category) && $category))
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap: 10px;">
                <p class="text-muted small mb-0">
                    Menampilkan <strong class="text-dark">{{ $posts->total() }}</strong> artikel
                    @if (isset($category) && $category)
                        pada kategori <strong class="text-dark">{{ $category->category_name }}</strong>
                    @endif
                    @if ($activeSearch !== '')
                        untuk kata kunci <strong class="text-dark">"{{ $activeSearch }}"</strong>
                    @endif
                </p>
            </div>
        @endif

        {{-- Posts Grid --}}
        <div class="row">
            @forelse ($posts as $post)
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 70 }}">
                    <article class="news-card">
                        <a href="{{ route('front.post_show', $post->post_slug) }}" class="news-card-media d-block">
                            <span class="news-date-pill">
                                <i class="far fa-calendar-alt"></i> {{ $post->created_at->format('d M Y') }}
                            </span>
                            @php
                                $imagePath = $post->post_image ? Storage::url($post->post_image) : asset('images/no-image.png');
                            @endphp
                            <img src="{{ $imagePath }}" alt="{{ strip_tags($post->post_title) }}" loading="lazy">
                            @foreach ($post->categories->take(1) as $cat)
                                <span class="news-category-pill">{{ $cat->category_name }}</span>
                            @endforeach
                        </a>
                        <div class="news-card-body">
                            <h3 class="news-card-title">
                                <a href="{{ route('front.post_show', $post->post_slug) }}">
                                    {{ Str::limit(strip_tags($post->post_title), 74, '...') }}
                                </a>
                            </h3>
                            <p class="news-card-excerpt">
                                {{ Str::limit(strip_tags($post->post_content), 115, '...') }}
                            </p>
                            <div class="news-card-footer">
                                <div class="author-chip">
                                    <span class="author-avatar">{{ strtoupper(substr($post->user->name ?? 'A', 0, 1)) }}</span>
                                    <span class="author-name">{{ $post->user->name ?? 'Admin Madrasah' }}</span>
                                </div>
                                <a href="{{ route('front.post_show', $post->post_slug) }}" class="read-more-link">
                                    Baca <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state-box">
                        <div class="empty-state-icon"><i class="far fa-newspaper"></i></div>
                        <h5 class="font-weight-bold mb-2">Berita Tidak Ditemukan</h5>
                        <p class="text-muted mb-4">
                            @if ($activeSearch !== '')
                                Tidak ada artikel yang cocok dengan kata kunci "{{ $activeSearch }}". Coba gunakan kata kunci lain.
                            @else
                                Silakan kembali lagi nanti untuk informasi dan kabar terbaru dari madrasah.
                            @endif
                        </p>
                        <a href="{{ route('front.berita') }}" class="btn-brand">
                            <i class="fas fa-redo"></i> Tampilkan Semua Berita
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($posts->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $posts->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
