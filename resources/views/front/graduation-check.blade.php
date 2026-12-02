@extends('layouts.front')

@section('title', 'Pengecekan Kelulusan Mandiri')

@push('css')
    <style>
        .grad-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }

        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            max-width: 520px;
            margin: 0 auto 28px;
        }

        .countdown-unit {
            background: var(--brand-darker);
            color: #ffffff;
            border-radius: 18px;
            padding: 18px 10px;
            text-align: center;
            box-shadow: var(--shadow-sm);
        }

        .countdown-val {
            display: block;
            font-size: clamp(1.6rem, 3vw, 2.5rem);
            font-weight: 800;
            color: #fde68a;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }

        .countdown-lbl {
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.65);
            margin-top: 6px;
        }

        .grad-status-banner {
            padding: 36px 24px;
            text-align: center;
            color: #ffffff;
        }

        .grad-status-banner.is-passed {
            background: linear-gradient(135deg, var(--brand-deep), var(--brand-primary));
        }

        .grad-status-banner.is-delayed {
            background: linear-gradient(135deg, #991b1b, #dc2626);
        }

        .grad-status-icon {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 14px;
        }

        .grad-student-box {
            border: 1.5px dashed var(--border-color);
            border-radius: 18px;
            background: var(--surface-page);
            padding: 28px 24px;
            text-align: center;
        }

        @media (max-width: 575.98px) {
            .countdown-grid {
                gap: 8px;
            }

            .countdown-unit {
                padding: 14px 6px;
                border-radius: 14px;
            }
        }
    </style>
@endpush

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Cek Kelulusan</span>
            </div>
            <h1>Pengecekan Kelulusan Mandiri</h1>
            <p class="hero-desc">
                Siswa tingkat akhir (Kelas 6, 9, atau 12) dapat memeriksa pengumuman kelulusan dan mengunduh Surat Keterangan Lulus (SKL) digital menggunakan NISN.
            </p>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if (!isset($student))
                    {{-- STATE 1: SEARCH BY NISN --}}
                    <div class="grad-card p-4 p-md-5">
                        <div class="text-center mb-4">
                            <span class="section-eyebrow"><i class="fas fa-shield-alt"></i> Verifikasi Identitas</span>
                            <h3 class="font-weight-bold mb-1">Cek Status Kelulusan Anda</h3>
                            <p class="text-muted small mb-0">Masukkan 10 digit Nomor Induk Siswa Nasional (NISN) pada kolom di bawah ini.</p>
                        </div>

                        @if (session('error'))
                            <div class="alert alert-danger border-0 rounded-lg mb-4 d-flex align-items-start" style="gap: 12px;">
                                <i class="fas fa-exclamation-circle mt-1"></i>
                                <div>
                                    <strong class="d-block">Pencarian Gagal</strong>
                                    <span class="small">{{ session('error') }}</span>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('public.graduation.check') }}" method="POST" class="mx-auto" style="max-width: 520px;">
                            @csrf
                            <div class="form-group mb-4">
                                <label for="nisn" class="small font-weight-bold text-dark">Nomor NISN Siswa</label>
                                <input type="text"
                                       id="nisn"
                                       name="nisn"
                                       value="{{ old('nisn') }}"
                                       class="form-control form-control-modern @error('nisn') is-invalid @enderror"
                                       style="font-size: 1.05rem; font-weight: 700; padding: 14px 18px;"
                                       placeholder="Masukkan 10 digit NISN Anda"
                                       required>
                                @error('nisn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn-brand btn-block py-3">
                                <i class="fas fa-search"></i> Cari Data Kelulusan
                            </button>
                        </form>
                    </div>
                @else
                    {{-- STATE 2: RESULT / COUNTDOWN --}}
                    <div class="mb-3">
                        <a href="{{ route('public.graduation') }}" class="btn-brand-outline" style="padding: 8px 18px; font-size: 0.85rem; background: #ffffff;">
                            <i class="fas fa-arrow-left"></i> Kembali ke Pencarian
                        </a>
                    </div>

                    @php
                        $hasDate = !empty($setting->announcement_date);
                        $isAnnounced = $hasDate && now()->gte($setting->announcement_date);
                    @endphp

                    @if (!$hasDate)
                        <div class="grad-card p-4 p-md-5 text-center">
                            <div class="empty-state-icon mx-auto mb-3" style="background: var(--brand-gold-soft); color: var(--brand-gold);">
                                <i class="fas fa-calendar-times"></i>
                            </div>
                            <span class="section-eyebrow mb-2">Jadwal Rilis</span>
                            <h4 class="font-weight-bold mb-2">Tanggal Rilis Belum Ditentukan</h4>
                            <p class="text-muted small mx-auto mb-0" style="max-width: 480px;">
                                Pihak madrasah belum menetapkan tanggal resmi rilis pengumuman kelulusan untuk jenjang kelas Anda. Silakan hubungi wali kelas untuk informasi lebih lanjut.
                            </p>
                        </div>
                    @elseif (!$isAnnounced)
                        <div class="grad-card p-4 p-md-5 text-center">
                            <div class="empty-state-icon mx-auto mb-3" style="background: var(--brand-soft); color: var(--brand-primary);">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
                            <span class="section-eyebrow mb-2">Data Siswa Ditemukan</span>
                            <h4 class="font-weight-bold mb-2">Hitung Mundur Pengumuman Kelulusan</h4>
                            <p class="text-muted small mx-auto mb-4" style="max-width: 500px;">
                                Hasil kelulusan atas nama <strong class="text-dark">{{ $student->nama_lengkap }}</strong> akan dibuka secara otomatis dalam:
                            </p>

                            <div class="countdown-grid">
                                <div class="countdown-unit">
                                    <span id="days" class="countdown-val">00</span>
                                    <span class="countdown-lbl">Hari</span>
                                </div>
                                <div class="countdown-unit">
                                    <span id="hours" class="countdown-val">00</span>
                                    <span class="countdown-lbl">Jam</span>
                                </div>
                                <div class="countdown-unit">
                                    <span id="minutes" class="countdown-val">00</span>
                                    <span class="countdown-lbl">Menit</span>
                                </div>
                                <div class="countdown-unit">
                                    <span id="seconds" class="countdown-val">00</span>
                                    <span class="countdown-lbl">Detik</span>
                                </div>
                            </div>

                            <div class="d-inline-flex align-items-center px-4 py-2 rounded-pill small font-weight-bold"
                                 style="background: var(--brand-soft); color: var(--brand-primary); gap: 8px;">
                                <i class="far fa-calendar-alt"></i>
                                <span>Jadwal Rilis: {{ $setting->announcement_date->translatedFormat('d F Y - H:i') }} WIB</span>
                            </div>
                        </div>
                    @else
                        @if ($student->student_status_id == 2)
                            {{-- GRADUATED --}}
                            <div class="grad-card">
                                <div class="grad-status-banner is-passed">
                                    <div class="grad-status-icon"><i class="fas fa-award"></i></div>
                                    <div class="small font-weight-bold text-uppercase mb-2" style="letter-spacing: 0.1em; color: #fde68a;">
                                        Hasil Kelulusan Resmi
                                    </div>
                                    <h2 class="text-white font-weight-bold mb-0">DINYATAKAN LULUS</h2>
                                </div>

                                <div class="p-4 p-md-5">
                                    <div class="grad-student-box mb-4">
                                        <small class="text-uppercase font-weight-bold text-muted d-block mb-1" style="letter-spacing: 0.08em;">Selamat Kepada</small>
                                        <h3 class="font-weight-bold text-dark mb-1">{{ $student->nama_lengkap }}</h3>
                                        <p class="small font-weight-bold text-muted mb-3">
                                            NISN: {{ $student->nisn }} &bull; Kelas: {{ $student->classGroup->group_name ?? '-' }}
                                        </p>
                                        <hr class="my-3">
                                        <p class="text-secondary font-italic mb-0" style="font-size: 0.95rem;">
                                            "{{ $setting->announcement_text ?: 'Selamat! Anda dinyatakan LULUS. Tetap semangat menempuh jenjang pendidikan berikutnya dan jaga nama baik almamater.' }}"
                                        </p>
                                    </div>

                                    <div class="text-center">
                                        <a href="{{ route('public.graduation.print-skl', ['nisn' => $student->nisn]) }}"
                                           target="_blank"
                                           class="btn-brand px-5 py-3">
                                            <i class="fas fa-print"></i> Cetak SKL Digital Resmi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- NOT GRADUATED / DELAYED --}}
                            <div class="grad-card">
                                <div class="grad-status-banner is-delayed">
                                    <div class="grad-status-icon"><i class="fas fa-info-circle"></i></div>
                                    <div class="small font-weight-bold text-uppercase mb-2" style="letter-spacing: 0.1em; opacity: 0.9;">
                                        Hasil Kelulusan
                                    </div>
                                    <h2 class="text-white font-weight-bold mb-0">Status: Tertunda / Belum Lulus</h2>
                                </div>

                                <div class="p-4 p-md-5">
                                    <div class="grad-student-box">
                                        <h4 class="font-weight-bold text-dark mb-1">{{ $student->nama_lengkap }}</h4>
                                        <p class="small font-weight-bold text-muted mb-3">
                                            NISN: {{ $student->nisn }} &bull; Kelas: {{ $student->classGroup->group_name ?? '-' }}
                                        </p>
                                        <p class="text-secondary mb-0" style="font-size: 0.95rem;">
                                            {{ $setting->non_graduation_text ?: 'Mohon maaf, Anda dinyatakan BELUM LULUS atau status tertunda. Silakan menghubungi pihak madrasah atau wali kelas untuk mendapatkan arahan lebih lanjut.' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if (isset($student) && !empty($setting->announcement_date) && now()->lt($setting->announcement_date))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const announcementDate = new Date("{{ $setting->announcement_date->format('Y-m-d H:i:s') }}").getTime();

                function updateTimer() {
                    const diff = announcementDate - Date.now();
                    if (diff <= 0) {
                        clearInterval(timerInterval);
                        location.reload();
                        return;
                    }
                    document.getElementById('days').innerText = String(Math.floor(diff / 86400000)).padStart(2, '0');
                    document.getElementById('hours').innerText = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                    document.getElementById('minutes').innerText = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                    document.getElementById('seconds').innerText = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                }

                updateTimer();
                const timerInterval = setInterval(updateTimer, 1000);
            });
        </script>
    @elseif (isset($student) && !empty($setting->announcement_date) && now()->gte($setting->announcement_date) && $student->student_status_id == 2)
        <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const end = Date.now() + 2600;
                const interval = setInterval(function () {
                    if (Date.now() > end) return clearInterval(interval);
                    confetti({
                        particleCount: 28,
                        startVelocity: 28,
                        spread: 360,
                        ticks: 60,
                        origin: { x: Math.random(), y: Math.random() - 0.2 }
                    });
                }, 260);
            });
        </script>
    @endif
@endpush
