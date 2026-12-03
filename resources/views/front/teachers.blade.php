@extends('layouts.front')

@section('title', 'Direktori Guru & Tenaga Kependidikan')

@push('css')
    <style>
        .teacher-filter-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-md);
            margin-bottom: 36px;
        }

        .teacher-tab-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--border-light);
        }

        .teacher-tab-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 16px;
            border-radius: 99px;
            background: var(--surface-page);
            border: 1px solid var(--border-color);
            color: var(--ink-secondary);
            font-size: 0.83rem;
            font-weight: 700;
            text-decoration: none !important;
            transition: var(--transition-base);
        }

        .teacher-tab-link:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: var(--brand-soft);
        }

        .teacher-tab-link.is-active {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(11, 110, 94, 0.22);
        }

        .teacher-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: var(--transition-base);
            box-shadow: var(--shadow-xs);
            text-align: center;
        }

        .teacher-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: var(--brand-soft-border);
        }

        .teacher-card-banner {
            height: 70px;
            background: linear-gradient(135deg, var(--brand-deep), var(--brand-primary));
            position: relative;
        }

        .teacher-card.is-leader .teacher-card-banner {
            background: linear-gradient(135deg, #92400e, #d97706);
        }

        .teacher-avatar-wrap {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            margin: -46px auto 14px;
            position: relative;
            z-index: 2;
            border: 4px solid #ffffff;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
            background: var(--brand-soft);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .teacher-avatar-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
        }

        .teacher-monogram {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--brand-primary);
            letter-spacing: -0.02em;
        }

        .teacher-card.is-leader .teacher-avatar-wrap {
            background: var(--brand-gold-soft);
        }

        .teacher-card.is-leader .teacher-monogram {
            color: var(--brand-gold);
        }

        .teacher-card-body {
            padding: 0 20px 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .teacher-duty-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--brand-gold-soft);
            color: #92400e;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 99px;
            margin-bottom: 8px;
        }

        .teacher-name {
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--ink-primary);
            margin-bottom: 4px;
            line-height: 1.35;
        }

        .teacher-position {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--brand-primary);
            margin-bottom: 12px;
        }

        .teacher-meta-footer {
            width: 100%;
            margin-top: auto;
            padding: 12px 16px;
            background: var(--surface-page);
            border-top: 1px solid var(--border-light);
            font-size: 0.78rem;
            color: var(--ink-muted);
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .certified-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #166534;
            background: #dcfce7;
            padding: 3px 10px;
            border-radius: 99px;
            margin-top: 4px;
        }
    </style>
@endpush

@section('content')
    <section class="page-hero">
        <div class="container page-hero-inner text-center">
            <div class="hero-breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home mr-1"></i> Beranda</a>
                <span class="sep"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Guru & Tenaga Kependidikan</span>
            </div>
            <h1>Dewan Guru & Staf Madrasah</h1>
            <p class="hero-desc mb-4">
                Mengenal tenaga pendidik dan kependidikan profesional yang berdedikasi membimbing peserta didik meraih prestasi dan akhlak mulia.
            </p>

            <div class="detail-hero-meta">
                <span><i class="fas fa-users mr-1 text-warning"></i> {{ $summary['total'] ?? 0 }} Total Pendidik & Staf</span>
                <span><i class="fas fa-user-tie mr-1 text-warning"></i> {{ $summary['structural'] ?? 0 }} Pimpinan Struktural</span>
                <span><i class="fas fa-certificate mr-1 text-warning"></i> {{ $summary['certified'] ?? 0 }} Bersertifikasi</span>
            </div>
        </div>
    </section>

    <div class="container content-overlap-wrap">
        {{-- Search & Group Tabs --}}
        <div class="teacher-filter-card">
            <form action="{{ route('front.teachers') }}" method="GET">
                <input type="hidden" name="group" value="{{ $group }}">
                <div class="d-flex flex-column flex-sm-row" style="gap: 10px;">
                    <div class="position-relative flex-grow-1">
                        <i class="fas fa-search position-absolute text-muted" style="left: 16px; top: 50%; transform: translateY(-50%);"></i>
                        <input type="text"
                               name="q"
                               value="{{ $search }}"
                               class="form-control form-control-modern"
                               style="padding-left: 44px;"
                               placeholder="Cari nama guru, jabatan, atau bidang keahlian...">
                    </div>
                    <button type="submit" class="btn-brand" style="padding: 12px 26px;">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    @if ($search !== '' || $group !== 'all')
                        <a href="{{ route('front.teachers') }}" class="btn btn-outline-secondary rounded-pill font-weight-bold" style="padding: 11px 18px; font-size: 0.88rem;">
                            <i class="fas fa-times mr-1"></i> Reset
                        </a>
                    @endif
                </div>
            </form>

            <div class="teacher-tab-pills">
                <a href="{{ route('front.teachers', array_filter(['group' => 'all', 'q' => $search])) }}"
                   class="teacher-tab-link {{ $group === 'all' ? 'is-active' : '' }}">
                    <i class="fas fa-th-large"></i> Semua ({{ $summary['total'] ?? 0 }})
                </a>
                <a href="{{ route('front.teachers', array_filter(['group' => 'struktural', 'q' => $search])) }}"
                   class="teacher-tab-link {{ $group === 'struktural' ? 'is-active' : '' }}">
                    <i class="fas fa-user-tie"></i> Pimpinan & Struktural
                </a>
                <a href="{{ route('front.teachers', array_filter(['group' => 'pendidik', 'q' => $search])) }}"
                   class="teacher-tab-link {{ $group === 'pendidik' ? 'is-active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i> Dewan Guru
                </a>
                <a href="{{ route('front.teachers', array_filter(['group' => 'tendik', 'q' => $search])) }}"
                   class="teacher-tab-link {{ $group === 'tendik' ? 'is-active' : '' }}">
                    <i class="fas fa-user-cog"></i> Staf & Tata Usaha
                </a>
            </div>
        </div>

        {{-- Teachers Grid --}}
        <div class="row">
            @forelse ($teachers as $teacher)
                @php
                    $isLeader = !empty($teacher->additional_duty);
                    $photoUrl = ($teacher->user && !empty($teacher->user->profile_photo_path) && Storage::disk('public')->exists($teacher->user->profile_photo_path))
                        ? Storage::url($teacher->user->profile_photo_path)
                        : null;

                    $words = preg_split('/\s+/', trim($teacher->name ?? 'G'));
                    $initials = strtoupper(substr($words[0] ?? 'G', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                @endphp

                <div class="col-xl-3 col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 60 }}">
                    <div class="teacher-card {{ $isLeader ? 'is-leader' : '' }}">
                        <div class="teacher-card-banner"></div>
                        <div class="teacher-avatar-wrap">
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $teacher->name }}" loading="lazy">
                            @else
                                <span class="teacher-monogram">{{ $initials }}</span>
                            @endif
                        </div>

                        <div class="teacher-card-body">
                            @if ($isLeader)
                                <span class="teacher-duty-pill">
                                    <i class="fas fa-star"></i> {{ $teacher->additional_duty }}
                                </span>
                            @endif

                            <h5 class="teacher-name">{{ $teacher->name }}</h5>
                            <div class="teacher-position">
                                {{ $teacher->position ?: 'Pendidik Madrasah' }}
                            </div>

                            @if ($teacher->certification_status)
                                <span class="certified-pill">
                                    <i class="fas fa-check-circle"></i> Guru Bersertifikasi
                                </span>
                            @endif
                        </div>

                        <div class="teacher-meta-footer">
                            @if ($teacher->education || $teacher->major)
                                <div>
                                    <i class="fas fa-graduation-cap mr-1" style="color: var(--brand-primary);"></i>
                                    <strong>{{ $teacher->education ?: 'Pendidikan' }}</strong>@if($teacher->major) &bull; {{ Str::limit($teacher->major, 32) }}@endif
                                </div>
                            @else
                                <div>
                                    <i class="fas fa-school mr-1" style="color: var(--brand-primary);"></i>
                                    {{ $setting->company_name ?? 'Madrasah' }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state-box">
                        <div class="empty-state-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <h5 class="font-weight-bold mb-2">Data Guru / Staf Tidak Ditemukan</h5>
                        <p class="text-muted mb-4">Coba ubah filter atau kata kunci pencarian Anda.</p>
                        <a href="{{ route('front.teachers') }}" class="btn-brand">
                            <i class="fas fa-redo"></i> Tampilkan Semua
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($teachers->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $teachers->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
@endsection
