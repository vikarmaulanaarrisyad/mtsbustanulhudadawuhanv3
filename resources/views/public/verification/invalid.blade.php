@extends('layouts.front')

@section('title', 'Verifikasi Dokumen Tidak Ditemukan')

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <a href="{{ route('verify.index') }}">Verifikasi Dokumen</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Tidak Valid</span>
            </div>
            <h1>Hasil Verifikasi Dokumen</h1>
            <p class="hero-desc">Pemeriksaan keabsahan kode dokumen pada sistem administrasi digital madrasah.</p>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="editorial-card">
                    <div class="text-center text-white p-4 p-md-5" style="background: linear-gradient(135deg, #991b1b, #dc2626);">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                             style="width: 68px; height: 68px; border-radius: 20px; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.32); font-size: 1.9rem;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h3 class="text-white font-weight-bold mb-1">Verifikasi Gagal</h3>
                        <p class="small mb-0" style="color: rgba(255,255,255,0.88);">
                            Kode verifikasi tidak terdaftar dalam arsip resmi kami.
                        </p>
                    </div>

                    <div class="p-4 p-md-5 text-center">
                        @if (!empty($code))
                            <p class="small text-muted mb-3">
                                Kode yang diperiksa:
                                <code class="px-2 py-1 rounded font-weight-bold" style="background: var(--surface-muted); color: #991b1b;">{{ $code }}</code>
                            </p>
                        @endif

                        <p class="text-secondary small mb-4" style="line-height: 1.7;">
                            Dokumen dengan kode atau nomor surat tersebut tidak ditemukan. Periksa kembali penulisan kode Anda atau coba masukkan ulang di bawah ini.
                        </p>

                        <div class="alert alert-danger border-0 rounded-lg text-left small mb-4">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Peringatan:</strong> Apabila Anda memegang dokumen fisik dengan kode ini, silakan konfirmasi langsung ke Tata Usaha madrasah untuk menghindari pemalsuan.
                        </div>

                        {{-- Inline Quick Retry Form --}}
                        <form action="{{ route('verify.search') }}" method="POST" class="mb-4 text-left">
                            @csrf
                            <label for="retryCode" class="small font-weight-bold text-dark">Coba Kode / Nomor Surat Lain</label>
                            <div class="d-flex flex-column flex-sm-row" style="gap: 8px;">
                                <input type="text"
                                       id="retryCode"
                                       name="code"
                                       class="form-control form-control-modern flex-grow-1"
                                       placeholder="Masukkan kode verifikasi..."
                                       required>
                                <button type="submit" class="btn-brand" style="padding: 11px 22px; font-size: 0.86rem;">
                                    <i class="fas fa-search"></i> Cek Ulang
                                </button>
                            </div>
                        </form>

                        <div class="d-flex flex-wrap justify-content-center pt-3 border-top" style="gap: 10px;">
                            <a href="{{ route('verify.index') }}" class="btn-brand-outline" style="padding: 9px 18px; font-size: 0.85rem;">
                                <i class="fas fa-qrcode"></i> Scan QR Kamera
                            </a>
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill font-weight-bold" style="padding: 9px 18px; font-size: 0.85rem;">
                                <i class="fas fa-home mr-1"></i> Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
