@extends('layouts.front')

@section('title', 'Verifikasi Keaslian Dokumen Digital')

@push('css')
    <style>
        .verify-mode-tabs {
            display: inline-flex;
            background: var(--surface-muted);
            padding: 5px;
            border-radius: 99px;
            border: 1px solid var(--border-color);
            margin-bottom: 26px;
        }

        .verify-mode-btn {
            border: none;
            background: transparent;
            color: var(--ink-secondary);
            font-size: 0.85rem;
            font-weight: 700;
            padding: 9px 20px;
            border-radius: 99px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition-base);
        }

        .verify-mode-btn.is-active {
            background: var(--brand-primary);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(11, 110, 94, 0.25);
        }

        #qrReaderWrap {
            max-width: 440px;
            margin: 0 auto;
            border-radius: 18px;
            overflow: hidden;
            border: 2px dashed var(--brand-soft-border);
            background: var(--surface-page);
            padding: 16px;
        }

        #qr-reader {
            border: none !important;
            border-radius: 12px;
            overflow: hidden;
        }

        .verify-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 99px;
            background: var(--brand-soft);
            color: var(--brand-deep);
            font-size: 0.78rem;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Verifikasi Dokumen</span>
            </div>
            <h1>Portal Verifikasi Keaslian Dokumen</h1>
            <p class="hero-desc mb-4">
                Validasi keabsahan Surat Keterangan Lulus (SKL), surat keterangan aktif, surat pindah, dan dokumen resmi lainnya melalui kode unik atau pemindaian QR Code.
            </p>
            <div class="detail-hero-meta">
                <span><i class="fas fa-shield-alt mr-1 text-warning"></i> Terhubung Arsip Resmi Madrasah</span>
                <span><i class="fas fa-qrcode mr-1 text-warning"></i> Dukung Scan Kamera QR Code</span>
                @if (($totalVerifiedDocs ?? 0) > 0)
                    <span><i class="fas fa-file-signature mr-1 text-warning"></i> {{ number_format($totalVerifiedDocs) }} Dokumen Terdaftar</span>
                @endif
            </div>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="editorial-card p-4 p-md-5 mb-4">
                    <div class="text-center">
                        <div class="verify-mode-tabs" role="tablist">
                            <button type="button" class="verify-mode-btn is-active" id="tabBtnManual" data-target="panelManual">
                                <i class="fas fa-keyboard"></i> Ketik Kode / No. Surat
                            </button>
                            <button type="button" class="verify-mode-btn" id="tabBtnScanner" data-target="panelScanner">
                                <i class="fas fa-qrcode"></i> Scan QR Kamera
                            </button>
                        </div>
                    </div>

                    {{-- Panel 1: Input Manual --}}
                    <div id="panelManual">
                        <div class="text-center mb-4">
                            <h3 class="font-weight-bold mb-1">Cek Keaslian Dokumen</h3>
                            <p class="text-muted small mb-0">
                                Masukkan <strong>Kode Verifikasi</strong> (di bawah QR Code) atau <strong>Nomor Surat</strong> yang tertera pada dokumen fisik.
                            </p>
                        </div>

                        <form action="{{ route('verify.search') }}" method="POST" class="mx-auto" style="max-width: 540px;">
                            @csrf
                            <div class="form-group mb-4">
                                <label for="code" class="small font-weight-bold text-dark">Kode Verifikasi / Nomor Surat</label>
                                <div class="position-relative">
                                    <i class="fas fa-fingerprint position-absolute text-muted" style="left: 16px; top: 50%; transform: translateY(-50%);"></i>
                                    <input type="text"
                                           id="code"
                                           name="code"
                                           value="{{ old('code') }}"
                                           class="form-control form-control-modern @error('code') is-invalid @enderror"
                                           style="font-size: 1rem; font-weight: 700; padding: 14px 18px 14px 44px; letter-spacing: 0.03em;"
                                           placeholder="Contoh: A8F3K9M2P1Q7 atau 001/MTs/2026"
                                           required>
                                </div>
                                @error('code')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn-brand btn-block py-3">
                                <i class="fas fa-search"></i> Verifikasi Dokumen Sekarang
                            </button>
                        </form>
                    </div>

                    {{-- Panel 2: Live QR Code Scanner --}}
                    <div id="panelScanner" style="display: none;">
                        <div class="text-center mb-4">
                            <h3 class="font-weight-bold mb-1">Pindai QR Code Dokumen</h3>
                            <p class="text-muted small mb-0">
                                Arahkan kamera HP atau webcam ke QR Code yang tercetak pada dokumen resmi madrasah.
                            </p>
                        </div>

                        <div id="qrReaderWrap" class="text-center">
                            <div id="qr-reader"></div>
                            <div id="qrStatusMsg" class="small text-muted mt-3">
                                Klik tombol di bawah untuk mengaktifkan kamera pemindai.
                            </div>
                            <div class="mt-3 d-flex justify-content-center" style="gap: 10px;">
                                <button type="button" id="startScannerBtn" class="btn-brand" style="padding: 9px 20px; font-size: 0.86rem;">
                                    <i class="fas fa-camera"></i> Aktifkan Kamera
                                </button>
                                <button type="button" id="stopScannerBtn" class="btn btn-outline-danger rounded-pill font-weight-bold" style="padding: 9px 18px; font-size: 0.86rem; display: none;">
                                    <i class="fas fa-stop mr-1"></i> Hentikan
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Supported Document Types --}}
                    <div class="mt-5 pt-4 border-top text-center">
                        <div class="small font-weight-bold text-muted text-uppercase mb-3" style="letter-spacing: 0.06em;">
                            Jenis Dokumen yang Dapat Diverifikasi
                        </div>
                        <div class="d-flex flex-wrap justify-content-center" style="gap: 8px;">
                            @if (isset($documentTypes) && $documentTypes->isNotEmpty())
                                @foreach ($documentTypes as $docType)
                                    <span class="verify-type-badge"><i class="fas fa-check-circle text-success"></i> {{ $docType }}</span>
                                @endforeach
                            @else
                                <span class="verify-type-badge"><i class="fas fa-check-circle text-success"></i> Surat Keterangan Lulus (SKL)</span>
                                <span class="verify-type-badge"><i class="fas fa-check-circle text-success"></i> Surat Keterangan Aktif</span>
                                <span class="verify-type-badge"><i class="fas fa-check-circle text-success"></i> Surat Pindah / Mutasi</span>
                                <span class="verify-type-badge"><i class="fas fa-check-circle text-success"></i> Piagam &amp; Sertifikat</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- 3-Step Guide --}}
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="ppdb-step-card flex-column">
                            <div class="ppdb-step-num">1</div>
                            <div>
                                <h6 class="font-weight-bold mb-1" style="font-size: 0.92rem;">Pindai QR atau Salin Kode</h6>
                                <p class="text-muted small mb-0">Temukan QR Code atau kode unik di bagian bawah dokumen resmi madrasah.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="ppdb-step-card flex-column">
                            <div class="ppdb-step-num">2</div>
                            <div>
                                <h6 class="font-weight-bold mb-1" style="font-size: 0.92rem;">Validasi Real-Time</h6>
                                <p class="text-muted small mb-0">Sistem mencocokkan kode secara otomatis dengan catatan arsip digital madrasah.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="ppdb-step-card flex-column">
                            <div class="ppdb-step-num">3</div>
                            <div>
                                <h6 class="font-weight-bold mb-1" style="font-size: 0.92rem;">Cocokkan Identitas</h6>
                                <p class="text-muted small mb-0">Pastikan nama pemilik, nomor surat, dan penanda tangan sesuai fisik dokumen.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabManual = document.getElementById('tabBtnManual');
            const tabScanner = document.getElementById('tabBtnScanner');
            const panelManual = document.getElementById('panelManual');
            const panelScanner = document.getElementById('panelScanner');
            const startBtn = document.getElementById('startScannerBtn');
            const stopBtn = document.getElementById('stopScannerBtn');
            const statusMsg = document.getElementById('qrStatusMsg');

            let html5QrCode = null;
            let scannerActive = false;

            function stopCamera() {
                if (html5QrCode && scannerActive) {
                    html5QrCode.stop().then(function () {
                        scannerActive = false;
                        startBtn.style.display = 'inline-flex';
                        stopBtn.style.display = 'none';
                        statusMsg.textContent = 'Kamera dihentikan.';
                    }).catch(function () {
                        scannerActive = false;
                    });
                }
            }

            tabManual.addEventListener('click', function () {
                tabManual.classList.add('is-active');
                tabScanner.classList.remove('is-active');
                panelManual.style.display = 'block';
                panelScanner.style.display = 'none';
                stopCamera();
            });

            tabScanner.addEventListener('click', function () {
                tabScanner.classList.add('is-active');
                tabManual.classList.remove('is-active');
                panelScanner.style.display = 'block';
                panelManual.style.display = 'none';
            });

            startBtn.addEventListener('click', function () {
                if (typeof Html5Qrcode === 'undefined') {
                    statusMsg.textContent = 'Library pemindai QR belum termuat. Silakan gunakan input kode manual.';
                    return;
                }

                statusMsg.textContent = 'Membuka kamera... mohon izinkan akses kamera pada browser Anda.';
                html5QrCode = html5QrCode || new Html5Qrcode('qr-reader');

                html5QrCode.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    function (decodedText) {
                        statusMsg.innerHTML = '<span class="text-success font-weight-bold"><i class="fas fa-check-circle mr-1"></i> QR terbaca! Mengarahkan ke hasil verifikasi...</span>';
                        stopCamera();

                        let extracted = decodedText.trim();
                        const match = extracted.match(/\/verify\/([^/?#]+)/i);
                        if (match && match[1]) {
                            extracted = decodeURIComponent(match[1]);
                        }
                        window.location.href = '{{ url('/verify') }}/' + encodeURIComponent(extracted);
                    },
                    function () {
                        // Ignore frame scan misses
                    }
                ).then(function () {
                    scannerActive = true;
                    startBtn.style.display = 'none';
                    stopBtn.style.display = 'inline-flex';
                    statusMsg.textContent = 'Arahkan kamera ke QR Code pada dokumen...';
                }).catch(function () {
                    statusMsg.innerHTML = '<span class="text-danger">Gagal mengakses kamera. Pastikan izin kamera aktif dan menggunakan HTTPS/localhost.</span>';
                });
            });

            stopBtn.addEventListener('click', stopCamera);
        });
    </script>
@endpush
