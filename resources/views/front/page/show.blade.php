@extends('layouts.front')

@section('title', $page->title)

@section('content')
    @php
        $bannerBg = !empty($setting->path_breadcrumb) ? Storage::url($setting->path_breadcrumb) : null;
    @endphp

    <section class="page-hero {{ $bannerBg ? 'page-hero-with-bg' : '' }}" @if($bannerBg) style="background-image: url('{{ $bannerBg }}');" @endif>
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">{{ $page->title }}</span>
            </div>
            <h1>{{ $page->title }}</h1>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row">
            {{-- Main Page Content --}}
            <div class="col-lg-8 mb-4 mb-lg-0">
                <article class="editorial-card">
                    <div class="p-4 p-md-5">
                        @if ($page->image)
                            <div class="mb-4 overflow-hidden" style="border-radius: 16px; border: 1px solid var(--border-color);">
                                <img src="{{ asset('storage/' . $page->image) }}" alt="{{ $page->title }}" class="w-100" style="max-height: 440px; object-fit: cover; display: block;">
                            </div>
                        @endif

                        <div class="editorial-prose">
                            {!! $page->body !!}
                        </div>

                        <div class="mt-5 pt-4 border-top">
                            <a href="{{ url('/') }}" class="btn-brand-outline" style="padding: 9px 22px; font-size: 0.88rem;">
                                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            {{-- Institutional Sidebar --}}
            <aside class="col-lg-4">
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
            </aside>
        </div>
    </div>
@endsection
