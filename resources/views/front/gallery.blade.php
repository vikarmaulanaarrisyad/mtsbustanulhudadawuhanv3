@extends('layouts.front')

@section('title', 'Galeri Kegiatan Madrasah')

@push('css')
    <style>
        .gallery-filter-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 22px 24px;
            box-shadow: var(--shadow-md);
            margin-bottom: 36px;
        }

        .gallery-album-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: var(--transition-base);
            box-shadow: var(--shadow-xs);
        }

        .gallery-album-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: var(--brand-soft-border);
        }

        .gallery-album-media {
            position: relative;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: var(--surface-muted);
            display: block;
        }

        .gallery-album-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .gallery-album-card:hover .gallery-album-media img {
            transform: scale(1.07);
        }

        .gallery-album-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(4, 36, 30, 0.72), transparent 55%);
            opacity: 0;
            transition: var(--transition-base);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .gallery-album-card:hover .gallery-album-overlay {
            opacity: 1;
        }

        .gallery-zoom-pill {
            background: rgba(255, 255, 255, 0.94);
            color: var(--brand-deep);
            padding: 8px 16px;
            border-radius: 99px;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .gallery-album-body {
            padding: 20px 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
    </style>
@endpush

@section('content')
    @php
        $schoolName = $site_setting->company_name ?? ($setting->company_name ?? 'MTs Bustanul Huda Dawuhan');
    @endphp

    <section class="page-hero">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Galeri Kegiatan</span>
            </div>
            <h1>Galeri Dokumentasi & Kegiatan</h1>
            <p class="hero-desc mb-4">
                Kumpulan momen kegiatan pembelajaran, ekstrakurikuler, prestasi, dan acara resmi di {{ $schoolName }}.
            </p>
            <div class="detail-hero-meta">
                <span><i class="far fa-images mr-1 text-warning"></i> {{ $totalAlbums ?? 0 }} Dokumentasi Foto</span>
                <span><i class="fas fa-expand-alt mr-1 text-warning"></i> Klik foto untuk tampilan layar penuh</span>
            </div>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        {{-- Search Bar --}}
        <div class="gallery-filter-card">
            <form action="{{ route('front.gallery') }}" method="GET">
                <div class="d-flex flex-column flex-sm-row" style="gap: 10px;">
                    <div class="position-relative flex-grow-1">
                        <i class="fas fa-search position-absolute text-muted" style="left: 16px; top: 50%; transform: translateY(-50%);"></i>
                        <input type="text"
                               name="q"
                               value="{{ $search }}"
                               class="form-control form-control-modern"
                               style="padding-left: 44px;"
                               placeholder="Cari judul kegiatan atau keterangan album...">
                    </div>
                    <button type="submit" class="btn-brand" style="padding: 12px 26px;">
                        <i class="fas fa-search"></i> Cari Galeri
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('front.gallery') }}" class="btn btn-outline-secondary rounded-pill font-weight-bold" style="padding: 11px 18px; font-size: 0.88rem;">
                            <i class="fas fa-times mr-1"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Photo Grid --}}
        <div class="row">
            @forelse ($albums as $album)
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 70 }}">
                    <article class="gallery-album-card">
                        <a href="{{ Storage::url($album->album_cover) }}"
                           class="glightbox gallery-album-media"
                           data-gallery="gallery-page"
                           data-title="{{ $album->album_title }}"
                           data-description="{{ $album->album_description ?? '' }}">
                            <img src="{{ Storage::url($album->album_cover) }}" alt="{{ $album->album_title }}" loading="lazy">
                            <span class="news-date-pill">
                                <i class="far fa-calendar-alt"></i>
                                {{ $album->created_at ? $album->created_at->format('d M Y') : '' }}
                            </span>
                            <div class="gallery-album-overlay">
                                <span class="gallery-zoom-pill">
                                    <i class="fas fa-search-plus"></i> Lihat Foto
                                </span>
                            </div>
                        </a>

                        <div class="gallery-album-body">
                            <h5 class="font-weight-bold mb-2" style="font-size: 1.02rem; line-height: 1.4;">
                                {{ $album->album_title }}
                            </h5>
                            @if ($album->album_description)
                                <p class="text-muted small mb-0" style="line-height: 1.6;">
                                    {{ Str::limit(strip_tags($album->album_description), 105) }}
                                </p>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state-box">
                        <div class="empty-state-icon"><i class="far fa-images"></i></div>
                        <h5 class="font-weight-bold mb-2">Dokumentasi Galeri Tidak Ditemukan</h5>
                        <p class="text-muted mb-4">
                            @if ($search !== '')
                                Tidak ada album yang sesuai dengan kata kunci "{{ $search }}".
                            @else
                                Belum ada dokumentasi foto yang diunggah saat ini.
                            @endif
                        </p>
                        @if ($search !== '')
                            <a href="{{ route('front.gallery') }}" class="btn-brand">
                                <i class="fas fa-redo"></i> Tampilkan Semua Galeri
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        @if ($albums->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $albums->links('pagination::bootstrap-4') }}
            </div>
        @endif

        {{-- Video Profil Section --}}
        @if (!empty($site_setting->youtube_link))
            <section class="mt-5 pt-4 border-top">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="text-center mb-4">
                            <span class="section-eyebrow mb-1"><i class="fab fa-youtube"></i> Video Profil</span>
                            <h3 class="font-weight-bold mb-1">Mengenal Lebih Dekat {{ $schoolName }}</h3>
                        </div>
                        <div class="video-profile-card">
                            <div class="embed-responsive embed-responsive-16by9 bg-dark">
                                @php
                                    $ytEmbed = $site_setting->youtube_link;
                                    if (str_contains($ytEmbed, 'watch?v=')) {
                                        $ytEmbed = str_replace('watch?v=', 'embed/', $ytEmbed);
                                    }
                                @endphp
                                <iframe class="embed-responsive-item" src="{{ $ytEmbed }}" title="Video Profil {{ $schoolName }}" allowfullscreen loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof GLightbox !== 'undefined') {
                GLightbox({
                    selector: '.glightbox',
                    touchNavigation: true,
                    loop: true
                });
            }
        });
    </script>
@endpush
