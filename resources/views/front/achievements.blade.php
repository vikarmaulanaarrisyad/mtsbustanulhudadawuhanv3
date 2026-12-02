@extends('layouts.front')

@section('title', 'Galeri Prestasi Siswa')

@push('css')
    <style>
        .ach-filter-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-md);
        }

        .ach-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: var(--transition-base);
            box-shadow: var(--shadow-xs);
        }

        .ach-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: var(--brand-soft-border);
        }

        .ach-media {
            position: relative;
            height: 210px;
            overflow: hidden;
            background: var(--surface-muted);
        }

        .ach-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ach-card:hover .ach-media img {
            transform: scale(1.06);
        }

        .ach-cat-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: rgba(255, 255, 255, 0.94);
            color: var(--brand-primary);
            padding: 5px 12px;
            border-radius: 99px;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
        }

        .ach-body {
            padding: 22px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .ach-footer {
            padding: 14px 22px;
            background: var(--surface-page);
            border-top: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--ink-muted);
        }

        .ach-footer i {
            color: var(--brand-primary);
            margin-right: 5px;
        }
    </style>
@endpush

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Galeri Prestasi</span>
            </div>
            <h1>Hall of Fame & Prestasi Siswa</h1>
            <p class="hero-desc">
                Jejak prestasi akademik, keagamaan, olahraga, dan non-akademik siswa-siswi terbaik kami di berbagai ajang kompetisi.
            </p>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        {{-- Filter Bar --}}
        <div class="ach-filter-card mb-5">
            <form action="{{ route('front.achievements') }}" method="GET" id="filterForm">
                <div class="row align-items-end">
                    <div class="col-lg-3 mb-3 mb-lg-0">
                        <span class="section-eyebrow mb-1"><i class="fas fa-filter"></i> Filter Data</span>
                        <h5 class="font-weight-bold mb-0">Telusuri Prestasi</h5>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3 mb-md-0">
                        <label for="academic_year" class="small font-weight-bold text-muted mb-1">Tahun Pelajaran</label>
                        <select name="academic_year" id="academic_year" class="form-control form-control-modern" onchange="this.form.submit()">
                            <option value="">Semua Tahun Pelajaran</option>
                            @foreach ($academicYears as $ay)
                                <option value="{{ $ay->id }}" {{ request('academic_year') == $ay->id ? 'selected' : '' }}>
                                    {{ $ay->academic_year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                        <label for="category" class="small font-weight-bold text-muted mb-1">Bidang Lomba</label>
                        <select name="category" id="category" class="form-control form-control-modern" onchange="this.form.submit()">
                            <option value="">Semua Bidang</option>
                            <option value="Akademik" {{ request('category') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                            <option value="Non-Akademik" {{ request('category') == 'Non-Akademik' ? 'selected' : '' }}>Non-Akademik</option>
                            <option value="Keagamaan" {{ request('category') == 'Keagamaan' ? 'selected' : '' }}>Keagamaan</option>
                            <option value="Olahraga" {{ request('category') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                        </select>
                    </div>
                    @if (request('academic_year') || request('category'))
                        <div class="col-lg-1 text-lg-right">
                            <a href="{{ route('front.achievements') }}" class="btn btn-outline-danger rounded-pill btn-block" title="Reset Filter" style="padding: 11px 0;">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </form>
        </div>

        {{-- Achievements Grid --}}
        <div class="row">
            @forelse ($achievements as $ach)
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 70 }}">
                    <div class="ach-card">
                        <div class="ach-media">
                            @if ($ach->category)
                                <span class="ach-cat-badge">{{ $ach->category }}</span>
                            @endif
                            @if ($ach->image)
                                <img src="{{ Storage::url($ach->image) }}" alt="{{ $ach->title }}" loading="lazy">
                            @else
                                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1000&auto=format&fit=crop" alt="{{ $ach->title }}" loading="lazy">
                            @endif
                        </div>

                        <div class="ach-body">
                            <div class="d-flex justify-content-between align-items-center mb-3" style="gap: 10px;">
                                <div class="medal-badge-box" style="width: 42px; height: 42px; font-size: 1.05rem;">
                                    <i class="fas fa-medal"></i>
                                </div>
                                <span class="achievement-rank-pill">{{ $ach->rank }}</span>
                            </div>

                            <h5 class="font-weight-bold mb-1" style="font-size: 1.08rem;">
                                {{ $ach->student->nama_lengkap ?? ($ach->student_name ?: '-') }}
                            </h5>
                            <p class="text-secondary font-weight-semibold mb-2" style="font-size: 0.94rem; line-height: 1.5;">
                                {{ $ach->title }}
                            </p>
                            @if ($ach->event_name)
                                <small class="text-muted mt-auto">
                                    <i class="fas fa-map-marker-alt mr-1"></i> {{ $ach->event_name }}
                                </small>
                            @endif
                        </div>

                        <div class="ach-footer">
                            <span><i class="far fa-calendar-alt"></i> {{ $ach->academicYear->academic_year ?? $ach->year }}</span>
                            <span><i class="fas fa-trophy"></i> {{ $ach->level ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state-box">
                        <div class="empty-state-icon"><i class="fas fa-trophy"></i></div>
                        <h5 class="font-weight-bold mb-2">Data Prestasi Tidak Ditemukan</h5>
                        <p class="text-muted mb-4">Belum ada data prestasi yang sesuai dengan filter yang dipilih.</p>
                        @if (request('academic_year') || request('category'))
                            <a href="{{ route('front.achievements') }}" class="btn-brand">
                                <i class="fas fa-redo"></i> Tampilkan Semua Prestasi
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

        @if ($achievements->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $achievements->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
