@extends('layouts.front')

@section('title', 'Dokumen Asli & Terverifikasi')

@section('content')
    @php
        $schoolName = $setting->company_name ?? 'MTs Bustanul Huda Dawuhan';
        $metadata = is_array($verification->metadata) ? $verification->metadata : [];
        $metaLabels = [
            'academic_year' => 'Tahun Pelajaran',
            'semester' => 'Semester',
            'class' => 'Kelas',
            'purpose' => 'Keperluan',
            'destination' => 'Tujuan',
            'notes' => 'Keterangan',
            'rank' => 'Peringkat',
            'event' => 'Kegiatan / Lomba',
        ];
    @endphp

    <section class="page-hero no-print">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <a href="{{ route('verify.index') }}">Verifikasi Dokumen</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Terverifikasi</span>
            </div>
            <h1>Hasil Verifikasi Dokumen</h1>
            <p class="hero-desc">Catatan keabsahan dokumen resmi yang terdaftar pada sistem administrasi {{ $schoolName }}.</p>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="editorial-card">
                    {{-- Official Verified Header --}}
                    <div class="text-center text-white p-4 p-md-5 position-relative"
                         style="background: linear-gradient(135deg, var(--brand-darker) 0%, var(--brand-deep) 55%, var(--brand-primary) 100%);">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                             style="width: 72px; height: 72px; border-radius: 22px; background: rgba(255,255,255,0.16); border: 1.5px solid rgba(255,255,255,0.34); font-size: 2rem;">
                            <i class="fas fa-check-circle text-warning"></i>
                        </div>
                        <span class="badge badge-pill px-4 py-2 mb-3"
                              style="background: #16a34a; color: #ffffff; font-size: 0.78rem; letter-spacing: 0.08em; box-shadow: 0 6px 18px rgba(22,163,74,0.35);">
                            <i class="fas fa-shield-alt mr-1"></i> DOKUMEN ASLI &amp; TERVERIFIKASI
                        </span>
                        <h3 class="text-white font-weight-bold mb-1">{{ $verification->document_type }}</h3>
                        <p class="small mb-0" style="color: rgba(255,255,255,0.82);">
                            Diterbitkan secara sah oleh <strong>{{ $schoolName }}</strong> &bull; Dicek {{ now()->translatedFormat('d F Y, H:i') }} WIB
                        </p>
                    </div>

                    {{-- Body: Details + QR Seal --}}
                    <div class="p-4 p-md-5">
                        <div class="row align-items-start">
                            <div class="{{ !empty($qrCode) ? 'col-md-8' : 'col-12' }}">
                                <table class="table table-borderless mb-0" style="font-size: 0.93rem;">
                                    <tr class="border-bottom">
                                        <td class="text-muted pl-0 py-3" width="42%">Jenis Dokumen</td>
                                        <td class="font-weight-bold text-right pr-0 py-3" style="color: var(--brand-primary);">{{ $verification->document_type }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted pl-0 py-3">Nomor Surat</td>
                                        <td class="font-weight-bold text-dark text-right pr-0 py-3">{{ $verification->document_number ?: '-' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted pl-0 py-3">Nama Pemilik</td>
                                        <td class="font-weight-bold text-dark text-right pr-0 py-3">{{ $verification->student->nama_lengkap ?? '-' }}</td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td class="text-muted pl-0 py-3">NIS / NISN</td>
                                        <td class="font-weight-bold text-dark text-right pr-0 py-3">
                                            {{ $verification->student->nis ?? '-' }} / {{ $verification->student->nisn ?? '-' }}
                                        </td>
                                    </tr>
                                    @if (!empty($verification->student->classGroup->group_name))
                                        <tr class="border-bottom">
                                            <td class="text-muted pl-0 py-3">Kelas / Rombel</td>
                                            <td class="font-weight-bold text-dark text-right pr-0 py-3">{{ $verification->student->classGroup->group_name }}</td>
                                        </tr>
                                    @endif
                                    <tr class="border-bottom">
                                        <td class="text-muted pl-0 py-3">Tanggal Terbit</td>
                                        <td class="font-weight-bold text-dark text-right pr-0 py-3">
                                            {{ $verification->created_at ? $verification->created_at->translatedFormat('d F Y') : '-' }}
                                        </td>
                                    </tr>
                                    @if ($verification->signed_by)
                                        <tr class="border-bottom">
                                            <td class="text-muted pl-0 py-3">Ditandatangani Oleh</td>
                                            <td class="font-weight-bold text-dark text-right pr-0 py-3">{{ $verification->signed_by }}</td>
                                        </tr>
                                    @endif
                                    @foreach ($metadata as $key => $val)
                                        @if (!is_array($val) && trim((string) $val) !== '')
                                            <tr class="border-bottom">
                                                <td class="text-muted pl-0 py-3">
                                                    {{ $metaLabels[$key] ?? ucwords(str_replace('_', ' ', (string) $key)) }}
                                                </td>
                                                <td class="font-weight-bold text-dark text-right pr-0 py-3">{{ $val }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                    <tr>
                                        <td class="text-muted pl-0 py-3">Kode Verifikasi</td>
                                        <td class="text-right pr-0 py-3">
                                            <code class="px-2 py-1 rounded" style="background: var(--surface-muted); color: var(--ink-primary); font-weight: 800; letter-spacing: 0.04em;">
                                                {{ $verification->verification_code }}
                                            </code>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            @if (!empty($qrCode))
                                <div class="col-md-4 mt-4 mt-md-0 text-center">
                                    <div class="p-3 rounded-lg" style="background: var(--surface-page); border: 1px solid var(--border-color);">
                                        <img src="{{ $qrCode }}" alt="QR Code Verifikasi {{ $verification->verification_code }}"
                                             class="img-fluid bg-white p-2 rounded" style="max-width: 150px; border: 1px solid var(--border-color);">
                                        <div class="small font-weight-bold text-dark mt-2">QR Validasi Resmi</div>
                                        <small class="text-muted d-block" style="font-size: 0.72rem;">Pindai untuk membuka tautan validasi ini</small>
                                        <button type="button" id="copyVerifyCodeBtn" class="reader-tool-btn w-100 mt-3 no-print">
                                            <i class="fas fa-copy"></i> <span>Salin Kode</span>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 p-3 rounded-lg small" style="background: var(--brand-soft); border: 1px solid var(--brand-soft-border); color: var(--brand-deep);">
                            <i class="fas fa-info-circle mr-2"></i>
                            Bukti validasi ini dihasilkan otomatis oleh sistem administrasi digital <strong>{{ $schoolName }}</strong> dan dapat dicetak sebagai lampiran verifikasi keabsahan dokumen.
                        </div>

                        <div class="mt-4 pt-4 border-top d-flex flex-wrap justify-content-between align-items-center no-print" style="gap: 12px;">
                            <a href="{{ route('verify.index') }}" class="btn-brand-outline" style="padding: 9px 20px; font-size: 0.86rem;">
                                <i class="fas fa-qrcode"></i> Verifikasi Dokumen Lain
                            </a>
                            <div class="d-flex" style="gap: 10px;">
                                <button type="button" onclick="window.print()" class="btn btn-outline-secondary rounded-pill font-weight-bold" style="padding: 9px 18px; font-size: 0.86rem;">
                                    <i class="fas fa-print mr-1"></i> Cetak Bukti
                                </button>
                                <a href="{{ route('front.index') }}" class="btn-brand" style="padding: 9px 22px; font-size: 0.86rem;">
                                    <i class="fas fa-home"></i> Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('copyVerifyCodeBtn')?.addEventListener('click', function () {
            if (!navigator.clipboard) return;
            const btn = this;
            navigator.clipboard.writeText('{{ $verification->verification_code }}').then(function () {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> <span>Kode Tersalin!</span>';
                btn.classList.add('is-active');
                setTimeout(function () {
                    btn.innerHTML = orig;
                    btn.classList.remove('is-active');
                }, 2000);
            });
        });
    </script>
@endpush
