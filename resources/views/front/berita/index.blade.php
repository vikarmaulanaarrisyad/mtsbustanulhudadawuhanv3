@extends('layouts.front')

@section('title', isset($category) ? 'Berita: ' . $category->category_name : 'Berita & Informasi')

@section('content')
    @php
        $bannerBg = !empty($setting->path_breadcrumb) ? asset('storage/' . $setting->path_breadcrumb) : null;
    @endphp

    <section class="page-hero {{ $bannerBg ? 'page-hero-with-bg' : '' }}" @if($bannerBg) style="background-image: url('{{ $bannerBg }}');" @endif>
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                @if (isset($category))
                    <a href="{{ route('front.berita') }}">Berita</a>
                    <span class="sep"><i class="fas fa-chevron-right"></i></span>
                    <span class="current">{{ $category->category_name }}</span>
                @else
                    <span class="current">Berita & Informasi</span>
                @endif
            </div>
            <h1>{{ isset($category) ? $category->category_name : 'Berita & Informasi Sekolah' }}</h1>
            <p class="hero-desc">
                Ikuti perkembangan kegiatan, pengumuman akademik, dan artikel edukatif terbaru dari lingkungan madrasah kami.
            </p>
        </div>
    </section>

    <section class="section-block section-surface-alt">
        <div class="container">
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
                                <img src="{{ $imagePath }}" alt="{{ $post->post_title }}">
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
                            <h5 class="font-weight-bold mb-2">Belum Ada Berita Tersedia</h5>
                            <p class="text-muted mb-4">Silakan kembali lagi nanti untuk informasi dan kabar terbaru dari madrasah.</p>
                            <a href="{{ url('/') }}" class="btn-brand">
                                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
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
    </section>
@endsection
