@extends('layouts.front')

@section('title', 'Cek Status Pendaftaran PPDB')

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Cek Status PPDB</span>
            </div>
            <h1>Cek Status Pendaftaran PPDB</h1>
            <p class="hero-desc">
                Masukkan nomor pendaftaran PPDB Anda untuk memantau status verifikasi berkas dan hasil seleksi secara langsung.
            </p>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="editorial-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="empty-state-icon mx-auto mb-3" style="background: var(--brand-soft); color: var(--brand-primary);">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4 class="font-weight-bold mb-1">Lacak Pendaftaran Anda</h4>
                        <p class="text-muted small mb-0">Gunakan nomor registrasi yang tertera pada bukti pendaftaran.</p>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger border-0 rounded-lg mb-4 d-flex align-items-center" style="gap: 10px;">
                            <i class="fas fa-exclamation-circle"></i>
                            <span class="small font-weight-semibold">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('front.ppdb_submit') }}" method="POST">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="registration_number" class="small font-weight-bold text-dark">Nomor Pendaftaran</label>
                            <input class="form-control form-control-modern @error('registration_number') is-invalid @enderror"
                                   id="registration_number"
                                   name="registration_number"
                                   type="text"
                                   value="{{ old('registration_number') }}"
                                   placeholder="Contoh: PPDB-2026-0001"
                                   style="font-weight: 700; padding: 14px 18px;"
                                   required>
                            @error('registration_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn-brand btn-block py-3">
                            <i class="fas fa-search"></i> Cek Status Sekarang
                        </button>
                    </form>

                    <div class="mt-4 pt-4 border-top text-center small text-muted">
                        Belum memiliki akun pendaftaran?
                        <a href="{{ route('register') }}" class="font-weight-bold">Daftar PPDB Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
