@extends('layouts.front')

@section('title', 'Hasil Pengumuman PPDB')

@section('content')
    <section class="page-hero no-print">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <a href="{{ route('front.ppdb_check') }}">Cek Status PPDB</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Hasil Seleksi</span>
            </div>
            <h1>Hasil Pengumuman PPDB</h1>
            <p class="hero-desc">Detail informasi pendaftaran dan status seleksi calon peserta didik baru.</p>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="editorial-card">
                    {{-- Status Banner --}}
                    @php
                        $statusBg = 'linear-gradient(135deg, #b45309, #d97706)';
                        $statusIcon = 'fa-hourglass-half';
                        $statusLabel = 'DALAM PROSES VERIFIKASI';

                        if ($registrant->status == 'diterima') {
                            $statusBg = 'linear-gradient(135deg, var(--brand-deep), var(--brand-primary))';
                            $statusIcon = 'fa-check-circle';
                            $statusLabel = 'LULUS / DITERIMA';
                        } elseif ($registrant->status == 'ditolak') {
                            $statusBg = 'linear-gradient(135deg, #991b1b, #dc2626)';
                            $statusIcon = 'fa-times-circle';
                            $statusLabel = 'TIDAK DITERIMA';
                        }
                    @endphp

                    <div class="text-center text-white p-4 p-md-5" style="background: {{ $statusBg }};">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                             style="width: 64px; height: 64px; border-radius: 18px; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.3); font-size: 1.75rem;">
                            <i class="fas {{ $statusIcon }}"></i>
                        </div>
                        <small class="text-uppercase font-weight-bold d-block mb-1" style="letter-spacing: 0.1em; opacity: 0.88;">
                            Status Pendaftaran Anda
                        </small>
                        <h2 class="text-white font-weight-bold mb-0">{{ $statusLabel }}</h2>
                    </div>

                    <div class="p-4 p-md-5">
                        <div class="row">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <h6 class="font-weight-bold text-uppercase small mb-3 pb-2 border-bottom" style="color: var(--brand-primary); letter-spacing: 0.06em;">
                                    <i class="fas fa-user mr-1"></i> Data Pendaftar
                                </h6>
                                <table class="table table-borderless table-sm mb-0" style="font-size: 0.92rem;">
                                    <tr>
                                        <td class="text-muted pl-0" width="42%">No. Registrasi</td>
                                        <td class="font-weight-bold text-dark">: {{ $registrant->registration_number }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted pl-0">Nama Lengkap</td>
                                        <td class="font-weight-bold text-dark">: {{ $registrant->nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted pl-0">Asal Sekolah</td>
                                        <td class="text-dark">: {{ $registrant->asal_sekolah ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>

                            <div class="col-md-6 pl-md-4">
                                <h6 class="font-weight-bold text-uppercase small mb-3 pb-2 border-bottom" style="color: var(--brand-primary); letter-spacing: 0.06em;">
                                    <i class="fas fa-clipboard-list mr-1"></i> Detail Pendaftaran
                                </h6>
                                <table class="table table-borderless table-sm mb-0" style="font-size: 0.92rem;">
                                    <tr>
                                        <td class="text-muted pl-0" width="42%">Jalur Masuk</td>
                                        <td class="font-weight-bold text-dark">: {{ $registrant->admissionType->admission_type_name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted pl-0">Gelombang</td>
                                        <td class="text-dark">: {{ $registrant->admissionPhase->phase_name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted pl-0">Tanggal Daftar</td>
                                        <td class="text-dark">: {{ $registrant->created_at->format('d/m/Y') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if ($registrant->status == 'diterima')
                            <div class="mt-4 p-4 rounded-lg" style="background: var(--brand-soft); border: 1px solid var(--brand-soft-border);">
                                <h6 class="font-weight-bold mb-1" style="color: var(--brand-deep);">
                                    <i class="fas fa-check-circle mr-1"></i> Selamat! Anda Dinyatakan Diterima
                                </h6>
                                <p class="small mb-0" style="color: var(--brand-deep);">
                                    Silakan melakukan proses daftar ulang ke madrasah dengan membawa berkas persyaratan yang diperlukan atau hubungi panitia PPDB.
                                </p>
                            </div>
                        @elseif ($registrant->status == 'pending' || $registrant->status == 'berkas_lengkap')
                            <div class="mt-4 p-4 rounded-lg" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                                <h6 class="font-weight-bold mb-1 text-primary">
                                    <i class="fas fa-info-circle mr-1"></i> Informasi Verifikasi
                                </h6>
                                <p class="small mb-0 text-secondary">
                                    Data pendaftaran Anda sedang dalam tahap verifikasi oleh tim panitia PPDB. Silakan periksa halaman ini secara berkala.
                                </p>
                            </div>
                        @endif

                        @if ($registrant->catatan_verifikasi)
                            <div class="mt-4 p-3 rounded-lg" style="background: var(--surface-page); border: 1px solid var(--border-color);">
                                <small class="text-muted font-weight-bold d-block mb-1">Catatan Panitia PPDB:</small>
                                <p class="mb-0 font-italic text-dark small">"{{ $registrant->catatan_verifikasi }}"</p>
                            </div>
                        @endif

                        <div class="mt-5 pt-4 border-top d-flex flex-wrap justify-content-between align-items-center no-print" style="gap: 12px;">
                            <a href="{{ route('front.ppdb_check') }}" class="btn-brand-outline" style="padding: 9px 20px; font-size: 0.86rem;">
                                <i class="fas fa-arrow-left"></i> Cek Nomor Lain
                            </a>
                            @if ($registrant->status == 'diterima')
                                <button type="button" onclick="window.print()" class="btn-brand" style="padding: 9px 22px; font-size: 0.86rem;">
                                    <i class="fas fa-print"></i> Cetak Bukti Kelulusan
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
