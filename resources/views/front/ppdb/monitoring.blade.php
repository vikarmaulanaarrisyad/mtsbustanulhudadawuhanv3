@extends('layouts.front')

@section('title', 'Monitoring Hasil Seleksi PPDB Real-Time')

@push('css')
    <meta http-equiv="refresh" content="60">
    <style>
        .refresh-pill {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 7px 18px;
            border-radius: 99px;
            font-size: 0.82rem;
            font-weight: 600;
            margin-top: 16px;
        }

        .refresh-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #4ade80;
            box-shadow: 0 0 10px #4ade80;
            animation: livePulse 2s infinite;
        }

        @keyframes livePulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.45); opacity: 0.55; }
            100% { transform: scale(1); opacity: 1; }
        }

        .monitoring-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 30px;
            margin-bottom: 28px;
            box-shadow: var(--shadow-sm);
        }

        .quota-pill-box {
            background: var(--brand-soft);
            border: 1px solid var(--brand-soft-border);
            border-left: 4px solid var(--brand-primary);
            border-radius: 14px;
            padding: 12px 18px;
            display: inline-block;
            text-align: left;
        }

        .table-monitoring {
            margin-bottom: 0;
        }

        .table-monitoring thead th {
            background: var(--surface-page);
            border-top: none;
            border-bottom: 1px solid var(--border-color);
            padding: 14px 16px;
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ink-muted);
        }

        .table-monitoring tbody td {
            padding: 15px 16px;
            vertical-align: middle;
            border-top: 1px solid var(--border-light);
            font-size: 0.92rem;
        }

        .rank-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.95rem;
        }

        .rank-top {
            background: var(--brand-gold-soft);
            color: var(--brand-gold);
        }

        .rank-normal {
            background: var(--surface-muted);
            color: var(--ink-muted);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 13px;
            border-radius: 99px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .status-accepted {
            background: #dcfce7;
            color: #166534;
        }

        .status-outside {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 767.98px) {
            .monitoring-card {
                padding: 20px 16px;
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
                <span class="current">Monitoring PPDB</span>
            </div>
            <h1>Monitoring Hasil Seleksi PPDB</h1>
            <p class="hero-desc">
                {{ $activePhase->phase_name }} &mdash; Tahun Pelajaran {{ $activePhase->academicYear->year_name ?? ($activePhase->academicYear->academic_year ?? '-') }}
            </p>
            <div class="refresh-pill">
                <span class="refresh-dot"></span>
                <span>Diperbarui otomatis setiap 60 detik</span>
            </div>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        @forelse ($admissionTypes as $type)
            @php
                $typeRegistrants = $registrants->get($type->id) ?? collect();
                $quota = $quotas->get($type->id) ?? 0;
            @endphp

            <div class="monitoring-card" data-aos="fade-up">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4" style="gap: 16px;">
                    <div>
                        <span class="section-eyebrow mb-1"><i class="fas fa-stream"></i> Peringkat Sementara</span>
                        <h4 class="font-weight-bold mb-1">Jalur {{ $type->admission_type_name }}</h4>
                        <p class="text-muted small mb-0">Diurutkan berdasarkan skor seleksi tertinggi dan waktu verifikasi.</p>
                    </div>
                    <div class="quota-pill-box">
                        <span class="d-block small text-muted font-weight-semibold">Kuota Tersedia</span>
                        <span class="h5 font-weight-bold mb-0" style="color: var(--brand-primary);">{{ $quota }} Siswa</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-monitoring">
                        <thead>
                            <tr>
                                <th width="90">Peringkat</th>
                                <th>Nama Calon Siswa</th>
                                <th class="text-center">No. Pendaftaran</th>
                                <th class="text-center">Skor Seleksi</th>
                                <th class="text-center">Status Sementara</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($typeRegistrants as $index => $reg)
                                @php
                                    $rank = $index + 1;
                                    $isInside = $rank <= $quota;

                                    $nameParts = explode(' ', $reg->nama_lengkap);
                                    $maskedName = $nameParts[0];
                                    if (count($nameParts) > 1) {
                                        $maskedName .= ' ' . substr($nameParts[1], 0, 1) . str_repeat('*', 5);
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <span class="rank-badge {{ $rank <= 3 ? 'rank-top' : 'rank-normal' }}">
                                            {{ $rank }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $maskedName }}</div>
                                        <small class="text-muted">{{ $reg->asal_sekolah }}</small>
                                    </td>
                                    <td class="text-center font-weight-bold text-muted">{{ $reg->registration_number }}</td>
                                    <td class="text-center">
                                        <span class="badge px-3 py-2" style="background: var(--surface-muted); color: var(--ink-primary); font-size: 0.9rem; border-radius: 8px;">
                                            {{ number_format($reg->selection_score, 2) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if ($isInside)
                                            <span class="status-pill status-accepted">
                                                <i class="fas fa-check-circle"></i> Lolos Kuota
                                            </span>
                                        @else
                                            <span class="status-pill status-outside">
                                                <i class="fas fa-clock"></i> Luar Kuota
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($typeRegistrants->count() > $quota)
                    <div class="mt-4 p-3 rounded-lg small" style="background: var(--brand-gold-soft); color: #92400e;">
                        <i class="fas fa-info-circle mr-2"></i>
                        Peserta pada peringkat <strong>&gt; {{ $quota }}</strong> berstatus cadangan dan berpeluang naik apabila peringkat di atasnya tidak melakukan daftar ulang.
                    </div>
                @endif
            </div>
        @empty
            <div class="empty-state-box">
                <div class="empty-state-icon"><i class="fas fa-users-slash"></i></div>
                <h5 class="font-weight-bold mb-1">Belum Ada Data Seleksi</h5>
                <p class="text-muted small mb-0">Data peringkat akan tampil setelah berkas pendaftar diverifikasi oleh panitia PPDB.</p>
            </div>
        @endforelse

        <div class="editorial-card p-4 text-center mt-4" style="background: #ffffff;">
            <h6 class="font-weight-bold mb-2">Catatan Penting</h6>
            <p class="text-muted small mb-0 mx-auto" style="max-width: 720px;">
                Peringkat di atas bersifat dinamis dan dapat berubah seiring bertambahnya pendaftar yang diverifikasi.
                Keputusan akhir kelulusan mengacu pada pengumuman resmi pada tanggal
                <strong>{{ $activePhase->announcement_date ? $activePhase->announcement_date->translatedFormat('d F Y') : '-' }}</strong>.
            </p>
        </div>
    </div>
@endsection
