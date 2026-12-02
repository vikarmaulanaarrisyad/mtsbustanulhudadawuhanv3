@extends('layouts.front')

@section('title', $page->title)

@section('content')
    @php
        $bannerBg = !empty($setting->path_breadcrumb) ? Storage::url($setting->path_breadcrumb) : null;
        $schoolName = $setting->company_name ?? 'MTs Bustanul Huda Dawuhan';
        $shareUrl = url()->current();
    @endphp

    {{-- Institutional Page Hero --}}
    <section class="page-hero {{ $bannerBg ? 'page-hero-with-bg' : '' }}" @if($bannerBg) style="background-image: url('{{ $bannerBg }}');" @endif>
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">{{ $page->title }}</span>
            </div>

            <div class="mx-auto" style="max-width: 820px;">
                <h1 class="mb-3">{{ $page->title }}</h1>
                <div class="detail-hero-meta">
                    <span><i class="fas fa-school mr-1 text-warning"></i> {{ $schoolName }}</span>
                    @if ($page->updated_at)
                        <span><i class="far fa-calendar-check mr-1 text-warning"></i> Diperbarui {{ $page->updated_at->translatedFormat('d F Y') }}</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row">
            {{-- Main Page Content --}}
            <div class="col-lg-8 mb-5 mb-lg-0">
                <article class="editorial-card">
                    <div class="p-4 p-md-5">
                        {{-- Reader Toolbar --}}
                        <div class="reader-toolbar no-print">
                            <div class="reader-tool-group">
                                <span class="small font-weight-bold text-muted mr-1">Ukuran Teks:</span>
                                <button type="button" class="reader-tool-btn" data-font-size="0.96rem" title="Perkecil Teks">A-</button>
                                <button type="button" class="reader-tool-btn is-active" data-font-size="1.04rem" title="Ukuran Normal">A</button>
                                <button type="button" class="reader-tool-btn" data-font-size="1.16rem" title="Perbesar Teks">A+</button>
                            </div>
                            <div class="reader-tool-group">
                                <button type="button" class="reader-tool-btn" id="copyPageLinkBtn">
                                    <i class="fas fa-link"></i> <span>Salin Tautan</span>
                                </button>
                                <button type="button" class="reader-tool-btn" onclick="window.print()">
                                    <i class="fas fa-print"></i> <span class="d-none d-sm-inline">Cetak</span>
                                </button>
                            </div>
                        </div>

                        {{-- Optional Featured Image --}}
                        @if ($page->image)
                            <a href="{{ asset('storage/' . $page->image) }}"
                               class="glightbox detail-featured-wrap"
                               data-gallery="page-detail"
                               data-title="{{ $page->title }}">
                                <img src="{{ asset('storage/' . $page->image) }}" alt="{{ $page->title }}">
                                <span class="detail-zoom-hint no-print">
                                    <i class="fas fa-search-plus"></i> Perbesar Gambar
                                </span>
                            </a>
                        @endif

                        {{-- Page Body --}}
                        <div class="editorial-prose" id="pageProse">
                            {!! $page->body !!}
                        </div>

                        {{-- Bottom Share & Back Bar --}}
                        <div class="mt-5 pt-4 border-top d-flex flex-wrap align-items-center justify-content-between no-print" style="gap: 14px;">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <span class="font-weight-bold small text-muted mr-1">Bagikan:</span>
                                <a href="https://api.whatsapp.com/send?text={{ urlencode($page->title . ' — ' . $shareUrl) }}"
                                   target="_blank" rel="noopener" class="share-pill-btn share-wa" aria-label="Bagikan ke WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                                   target="_blank" rel="noopener" class="share-pill-btn share-fb" aria-label="Bagikan ke Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            </div>

                            <a href="{{ url('/') }}" class="btn-brand-outline" style="padding: 9px 22px; font-size: 0.86rem;">
                                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            {{-- Sticky Institutional Sidebar --}}
            <aside class="col-lg-4 no-print">
                <div class="detail-sidebar-sticky">
                    @include('layouts.partials.sambutan-kepala')

                    <div class="sidebar-card">
                        <div class="sidebar-header">
                            <i class="fas fa-newspaper"></i>
                            <span>Berita Terbaru</span>
                        </div>
                        <div class="sidebar-body sidebar-list-scroll">
                            @include('layouts.partials.breaking-news')
                        </div>
                    </div>

                    <div class="sidebar-card">
                        <div class="sidebar-header">
                            <i class="fas fa-bullhorn"></i>
                            <span>Pengumuman</span>
                        </div>
                        <div class="sidebar-body sidebar-list-scroll">
                            @include('layouts.partials.announcements')
                        </div>
                    </div>

                    <div class="sidebar-card">
                        <div class="sidebar-header">
                            <i class="fas fa-trophy"></i>
                            <span>Prestasi</span>
                        </div>
                        <div class="sidebar-body sidebar-list-scroll">
                            @include('layouts.partials.prestasi')
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof GLightbox !== 'undefined') {
                GLightbox({ selector: '.glightbox' });
            }

            const prose = document.getElementById('pageProse');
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

            document.getElementById('copyPageLinkBtn')?.addEventListener('click', function () {
                if (!navigator.clipboard) return;
                const btn = this;
                navigator.clipboard.writeText(window.location.href).then(function () {
                    const original = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-check"></i> <span>Tersalin!</span>';
                    btn.classList.add('is-active');
                    setTimeout(function () {
                        btn.innerHTML = original;
                        btn.classList.remove('is-active');
                    }, 2000);
                });
            });
        });
    </script>
@endpush
