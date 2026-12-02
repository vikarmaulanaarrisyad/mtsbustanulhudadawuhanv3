@extends('layouts.front')

@section('title', 'Tentang Kami')

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Tentang Kami</span>
            </div>
            <h1>Tentang {{ $setting->company_name ?? 'Madrasah Kami' }}</h1>
            <p class="hero-desc">{{ $setting->short_description ?? 'Mengenal visi, misi, dan komitmen pendidikan madrasah kami.' }}</p>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="editorial-card p-4 p-md-5">
                    <div class="editorial-prose">
                        @if(!empty($setting->about))
                            {!! $setting->about !!}
                        @else
                            <p>Selamat datang di portal resmi {{ $setting->company_name ?? 'MTs Bustanul Huda Dawuhan' }}. Kami berkomitmen menyelenggarakan pendidikan berkualitas yang memadukan ilmu pengetahuan modern dengan nilai-nilai keislaman.</p>
                        @endif
                    </div>
                    <div class="mt-4 pt-4 border-top">
                        <a href="{{ url('/') }}" class="btn-brand-outline" style="padding: 9px 22px; font-size: 0.88rem;">
                            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
