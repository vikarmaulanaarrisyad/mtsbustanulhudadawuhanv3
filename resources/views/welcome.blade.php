@extends('layouts.front')

@section('content')
    @php
        $schoolName = $site_setting->company_name ?? ($setting->company_name ?? 'MTs Bustanul Huda Dawuhan');
    @endphp

    {{-- 1. HERO CAROUSEL --}}
    <section class="hero-carousel">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="6000">
            @if ($sliders->isNotEmpty())
                @if ($sliders->count() > 1)
                    <ol class="carousel-indicators">
                        @foreach ($sliders as $key => $slider)
                            <li data-target="#heroCarousel" data-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></li>
                        @endforeach
                    </ol>
                @endif

                <div class="carousel-inner">
                    @foreach ($sliders as $key => $slider)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="{{ Storage::url($slider->image) }}" alt="{{ $slider->caption ?? $schoolName }}">
                            <div class="carousel-caption">
                                <div class="hero-caption-box">
                                    <div class="hero-eyebrow">
                                        <i class="fas fa-school"></i>
                                        <span>{{ $ppdbOpen ? 'PPDB Tahun Ajaran Baru Dibuka' : 'Portal Resmi ' . $schoolName }}</span>
                                    </div>
                                    <h1 class="hero-title">{{ $slider->caption ?: 'Selamat Datang di ' . $schoolName }}</h1>
                                    <p class="hero-lead">
                                        Membangun generasi cerdas, berakhlak mulia, berkarakter Islami, dan siap bersaing di era digital.
                                    </p>
                                    <div class="hero-cta-group">
                                        <a href="{{ route('register') }}" class="btn-gold">
                                            <i class="fas fa-user-plus"></i> Daftar PPDB Online
                                        </a>
                                        <a href="#news" class="btn-hero-glass">
                                            <i class="fas fa-newspaper"></i> Berita & Informasi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070" alt="{{ $schoolName }}">
                        <div class="carousel-caption">
                            <div class="hero-caption-box">
                                <div class="hero-eyebrow">
                                    <i class="fas fa-school"></i>
                                    <span>Portal Resmi {{ $schoolName }}</span>
                                </div>
                                <h1 class="hero-title">Mencetak Generasi Unggul & Berakhlakul Karimah</h1>
                                <p class="hero-lead">
                                    Pusat pendidikan madrasah berkualitas yang memadukan kurikulum nasional modern dengan nilai-nilai keislaman.
                                </p>
                                <div class="hero-cta-group">
                                    <a href="{{ route('register') }}" class="btn-gold">
                                        <i class="fas fa-user-plus"></i> Daftar PPDB Online
                                    </a>
                                    <a href="#news" class="btn-hero-glass">
                                        <i class="fas fa-newspaper"></i> Berita & Informasi
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($sliders->count() > 1)
                <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Sebelumnya</span>
                </a>
                <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Selanjutnya</span>
                </a>
            @endif
        </div>
    </section>

    {{-- 2. INFO TICKER + QUICK ACCESS DIGITAL SERVICES --}}
    <section class="hero-overlap-wrap pb-4">
        <div class="container">
            {{-- Info Ticker --}}
            <div class="ticker-bar" data-aos="fade-up">
                <div class="ticker-badge">
                    <i class="fas fa-bullhorn"></i>
                    <span>Info Terkini</span>
                </div>
                <div class="ticker-viewport">
                    <div class="ticker-track">
                        @if ($quetes->isNotEmpty())
                            @foreach ($quetes as $q)
                                <span class="ticker-entry">
                                    <span class="ticker-dot"></span>
                                    {{ $q->quote }}
                                </span>
                            @endforeach
                        @else
                            <span class="ticker-entry">
                                <span class="ticker-dot"></span>
                                Selamat datang di portal resmi {{ $schoolName }}.
                            </span>
                            <span class="ticker-entry">
                                <span class="ticker-dot"></span>
                                Pendaftaran Peserta Didik Baru (PPDB) dapat dilakukan secara online melalui website ini.
                            </span>
                            <span class="ticker-entry">
                                <span class="ticker-dot"></span>
                                Membangun Generasi Cerdas, Berakhlak Mulia, dan Berdaya Saing Global.
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Quick Access Digital Services --}}
            <div class="quick-services-grid">
                <div class="row">
                    <div class="col-lg-3 col-sm-6 mb-3" data-aos="fade-up" data-aos-delay="50">
                        <a href="{{ route('register') }}" class="quick-service-card is-gold">
                            <div class="quick-service-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div>
                                <div class="quick-service-title">Pendaftaran PPDB</div>
                                <p class="quick-service-desc">Daftar siswa baru secara online</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-3" data-aos="fade-up" data-aos-delay="100">
                        <a href="{{ route('front.ppdb_check') }}" class="quick-service-card">
                            <div class="quick-service-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <div>
                                <div class="quick-service-title">Cek Status PPDB</div>
                                <p class="quick-service-desc">Pantau hasil verifikasi berkas</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-3" data-aos="fade-up" data-aos-delay="150">
                        <a href="{{ route('front.ppdb_monitoring') }}" class="quick-service-card">
                            <div class="quick-service-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <div>
                                <div class="quick-service-title">Monitoring Seleksi</div>
                                <p class="quick-service-desc">Peringkat & kuota real-time</p>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-3" data-aos="fade-up" data-aos-delay="200">
                        <a href="{{ route('public.graduation') }}" class="quick-service-card">
                            <div class="quick-service-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <div>
                                <div class="quick-service-title">Cek Kelulusan</div>
                                <p class="quick-service-desc">Pengumuman & unduh SKL</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. SAMBUTAN KEPALA MADRASAH --}}
    <section class="section-block section-surface-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0 text-center" data-aos="fade-right">
                    <div class="principal-photo-frame">
                        @php
                            $kepsekImage = isset($welcomeMessage) && $welcomeMessage->path_image && Storage::disk('public')->exists($welcomeMessage->path_image)
                                ? Storage::url($welcomeMessage->path_image)
                                : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=600&auto=format&fit=crop';
                        @endphp
                        <img src="{{ $kepsekImage }}" alt="Kepala Madrasah {{ $schoolName }}">
                        <div class="principal-floating-card">
                            <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                {{ $welcomeMessage->name ?? 'Kepala Madrasah' }}
                            </div>
                            <small class="text-muted">Kepala {{ $schoolName }}</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 pl-lg-5" data-aos="fade-left">
                    <span class="section-eyebrow"><i class="fas fa-comment-dots"></i> Sambutan Kepala Madrasah</span>
                    <h2 class="section-title mb-4">
                        Selamat Datang di <span style="color: var(--brand-primary);">{{ $schoolName }}</span>
                    </h2>

                    <div class="principal-message-body">
                        @if (isset($welcomeMessage) && $welcomeMessage->content)
                            {!! $welcomeMessage->content !!}
                        @else
                            <p class="font-weight-bold text-dark">Assalamu'alaikum Warahmatullahi Wabarakatuh</p>
                            <p>Alhamdulillah, puji syukur senantiasa kita panjatkan ke hadirat Allah SWT. Kami merasa bangga menyambut kehadiran Anda di portal informasi digital resmi madrasah kami.</p>
                            <p>Kami berkomitmen mencetak generasi yang unggul dalam ilmu pengetahuan, tangguh menghadapi perkembangan zaman, serta memiliki landasan akhlak mulia sesuai nilai-nilai ajaran Islam melalui perpaduan kurikulum modern dan pendidikan karakter Islami.</p>
                            <p class="mb-0">Semoga website ini menjadi jembatan informasi yang transparan, informatif, dan bermanfaat bagi wali murid, peserta didik, serta masyarakat luas.</p>
                        @endif
                    </div>

                    <div class="principal-signature">
                        <div class="principal-signature-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <div>
                            <h6 class="font-weight-bold mb-0">{{ $welcomeMessage->name ?? 'Kepala Madrasah' }}</h6>
                            <small class="text-muted">Kepala Madrasah — {{ $schoolName }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. KEUNGGULAN MADRASAH --}}
    <section class="section-block section-surface-alt">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-eyebrow"><i class="fas fa-star"></i> Keunggulan Kami</span>
                <h2 class="section-title">Mengapa Memilih {{ $schoolName }}?</h2>
                <p class="section-subtitle">
                    Kami menghadirkan lingkungan belajar yang terarah, berkarakter Islami, dan terintegrasi dengan teknologi pendidikan modern.
                </p>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="50">
                    <div class="choice-card">
                        <div class="choice-icon-box">
                            <i class="fas fa-mosque"></i>
                        </div>
                        <h4>Pendidikan Islami Terpadu</h4>
                        <p>Kurikulum yang mengintegrasikan pembinaan akhlak, tahfidz, dan ibadah harian dengan ilmu pengetahuan umum secara seimbang.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="120">
                    <div class="choice-card">
                        <div class="choice-icon-box">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4>Fasilitas & Layanan Digital</h4>
                        <p>Didukung sistem akademik digital, ujian berbasis komputer (CBT), laboratorium, serta transparansi informasi untuk orang tua.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="190">
                    <div class="choice-card">
                        <div class="choice-icon-box">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4>Prestasi Akademik & Non-Akademik</h4>
                        <p>Pembinaan intensif oleh tenaga pendidik berpengalaman untuk mengantarkan siswa berprestasi di tingkat daerah hingga nasional.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. STATISTIK MADRASAH --}}
    <section class="stats-section">
        <div class="container position-relative" style="z-index: 2;">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="section-eyebrow" style="background: rgba(255,255,255,0.14); color: #fde68a;">
                    <i class="fas fa-chart-pie"></i> Data & Fakta
                </span>
                <h2 class="section-title text-white mb-2">Sekilas {{ $schoolName }}</h2>
                <p class="mb-0 mx-auto" style="color: rgba(255,255,255,0.78); max-width: 560px;">
                    Komitmen nyata kami dalam membangun ekosistem pendidikan yang berkualitas dan berkelanjutan.
                </p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-6 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="50">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <div class="stat-number counter" data-target="{{ $stats['teacher_count'] ?? 0 }}">0</div>
                        <p class="stat-label">Guru & Staf</p>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
                        <div class="stat-number counter" data-target="{{ $stats['student_count'] ?? 0 }}">0</div>
                        <p class="stat-label">Siswa Aktif</p>
                    </div>
                </div>
                <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-number counter" data-target="{{ $stats['extracurricular_count'] ?? 0 }}">0</div>
                        <p class="stat-label">Ekstrakurikuler</p>
                    </div>
                </div>
                <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-medal"></i></div>
                        <div class="stat-number counter" data-target="{{ $stats['achievement_count'] ?? 0 }}">0</div>
                        <p class="stat-label">Prestasi Diraih</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5B. PPDB LIVE & ALUR PENDAFTARAN --}}
    <section id="ppdb" class="section-block section-surface-alt">
        <div class="container">
            <div class="row align-items-stretch">
                {{-- Kolom Kiri: Info & Alur Pendaftaran --}}
                <div class="col-lg-7 mb-4 mb-lg-0" data-aos="fade-right">
                    <span class="ppdb-status-pill {{ $ppdbOpen ? 'is-open' : 'is-info' }}">
                        @if ($ppdbOpen)
                            <span class="ppdb-live-dot"></span>
                            <span>PPDB Online Sedang Dibuka</span>
                        @else
                            <i class="fas fa-graduation-cap"></i>
                            <span>Informasi PPDB Online</span>
                        @endif
                    </span>

                    <h2 class="section-title mb-2">
                        Penerimaan Peserta Didik Baru
                        <span style="color: var(--brand-primary);">
                            {{ $academicYear->academic_year ?? (date('Y') . '/' . (date('Y') + 1)) }}
                        </span>
                    </h2>
                    <p class="text-muted mb-3" style="max-width: 600px;">
                        Proses pendaftaran siswa baru {{ $schoolName }} kini lebih mudah, transparan, dan dapat dipantau secara langsung dari rumah.
                    </p>

                    @if (isset($activePhase) && $activePhase)
                        <div class="ppdb-phase-strip">
                            <span class="ppdb-phase-badge">
                                <i class="fas fa-flag"></i> {{ $activePhase->phase_name }}
                            </span>
                            @if ($activePhase->phase_start_date && $activePhase->phase_end_date)
                                <span class="ppdb-phase-badge">
                                    <i class="far fa-calendar-alt"></i>
                                    {{ \Carbon\Carbon::parse($activePhase->phase_start_date)->translatedFormat('d M') }} &ndash; {{ \Carbon\Carbon::parse($activePhase->phase_end_date)->translatedFormat('d M Y') }}
                                </span>
                            @endif
                            @if (($totalQuota ?? 0) > 0)
                                <span class="ppdb-phase-badge">
                                    <i class="fas fa-users"></i> Kuota: {{ $totalQuota }} Siswa
                                </span>
                            @endif
                        </div>
                    @endif

                    {{-- 4 Langkah Mudah --}}
                    <div class="row mb-4">
                        <div class="col-sm-6 mb-3">
                            <div class="ppdb-step-card">
                                <div class="ppdb-step-num">1</div>
                                <div>
                                    <h6 class="font-weight-bold mb-1" style="font-size: 0.94rem;">Buat Akun PPDB</h6>
                                    <p class="text-muted small mb-0">Registrasi akun calon siswa baru melalui formulir online.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="ppdb-step-card">
                                <div class="ppdb-step-num">2</div>
                                <div>
                                    <h6 class="font-weight-bold mb-1" style="font-size: 0.94rem;">Lengkapi Biodata</h6>
                                    <p class="text-muted small mb-0">Isi data diri, asal sekolah, dan unggah berkas persyaratan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3 mb-sm-0">
                            <div class="ppdb-step-card">
                                <div class="ppdb-step-num">3</div>
                                <div>
                                    <h6 class="font-weight-bold mb-1" style="font-size: 0.94rem;">Verifikasi Panitia</h6>
                                    <p class="text-muted small mb-0">Berkas diperiksa secara transparan oleh panitia PPDB.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="ppdb-step-card">
                                <div class="ppdb-step-num">4</div>
                                <div>
                                    <h6 class="font-weight-bold mb-1" style="font-size: 0.94rem;">Pantau & Daftar Ulang</h6>
                                    <p class="text-muted small mb-0">Cek peringkat seleksi secara real-time dan cetak bukti lulus.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                        <a href="{{ route('register') }}" class="btn-brand">
                            <i class="fas fa-user-plus"></i> Daftar PPDB Sekarang
                        </a>
                        <a href="{{ route('front.ppdb_monitoring') }}" class="btn-brand-outline">
                            <i class="fas fa-chart-line"></i> Monitoring Seleksi
                        </a>
                        <a href="{{ route('front.ppdb_check') }}" class="read-more-link ml-1">
                            Cek Status <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                {{-- Kolom Kanan: Pendaftar Terbaru (Live) --}}
                <div class="col-lg-5" data-aos="fade-left">
                    <div class="ppdb-live-card">
                        <div class="ppdb-live-header">
                            <div>
                                <div class="font-weight-bold" style="font-size: 1rem;">
                                    <i class="fas fa-user-check text-warning mr-2"></i>Pendaftar Terbaru
                                </div>
                                <small style="color: rgba(255,255,255,0.78);">Nama disamarkan demi keamanan privasi</small>
                            </div>
                            <span class="badge badge-pill px-3 py-1" style="background: rgba(255,255,255,0.16); color: #fde68a; font-size: 0.72rem;">
                                LIVE
                            </span>
                        </div>

                        <div class="flex-grow-1">
                            @forelse ($ppdbRegistrants as $reg)
                                <div class="ppdb-registrant-row">
                                    <div class="author-avatar" style="width: 38px; height: 38px; font-size: 0.85rem;">
                                        {{ strtoupper(substr($reg->masked_name ?: 'P', 0, 1)) }}
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="font-weight-bold text-dark small text-truncate">{{ $reg->masked_name }}</div>
                                        <small class="text-muted d-block text-truncate">{{ $reg->asal_sekolah ?: 'Calon Peserta Didik' }}</small>
                                    </div>
                                    <small class="text-muted text-nowrap" style="font-size: 0.75rem;">
                                        {{ $reg->created_at ? $reg->created_at->diffForHumans() : '' }}
                                    </small>
                                </div>
                            @empty
                                <div class="p-5 text-center">
                                    <div class="empty-state-icon mx-auto mb-3" style="background: var(--brand-soft); color: var(--brand-primary);">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                    <h6 class="font-weight-bold mb-1">Pendaftaran Telah Siap</h6>
                                    <p class="text-muted small mb-3">
                                        Jadilah pendaftar pertama untuk Tahun Pelajaran {{ $academicYear->academic_year ?? (date('Y') . '/' . (date('Y') + 1)) }}.
                                    </p>
                                    <a href="{{ route('register') }}" class="btn-brand" style="padding: 9px 20px; font-size: 0.84rem;">
                                        <i class="fas fa-arrow-right"></i> Mulai Daftar
                                    </a>
                                </div>
                            @endforelse
                        </div>

                        <div class="p-3 bg-light border-top text-center">
                            <a href="{{ route('front.ppdb_monitoring') }}" class="read-more-link justify-content-center">
                                Lihat Peringkat & Kuota Selengkapnya <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. BERITA & INFORMASI TERBARU --}}
    <section id="news" class="section-block section-surface-white">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5" style="gap: 16px;" data-aos="fade-up">
                <div>
                    <span class="section-eyebrow"><i class="fas fa-newspaper"></i> Kabar Madrasah</span>
                    <h2 class="section-title mb-1">Berita & Informasi Terbaru</h2>
                    <p class="section-subtitle">Dokumentasi kegiatan, pengumuman penting, dan artikel terbaru dari madrasah.</p>
                </div>
                <a href="{{ route('front.berita') }}" class="btn-brand-outline">
                    Semua Berita <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="row">
                @forelse ($posts as $post)
                    <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                        <article class="news-card">
                            <a href="{{ route('front.post_show', $post->post_slug) }}" class="news-card-media d-block">
                                <span class="news-date-pill">
                                    <i class="far fa-calendar-alt"></i> {{ $post->created_at->format('d M Y') }}
                                </span>
                                @php
                                    $imagePath = $post->post_image ? Storage::url($post->post_image) : asset('images/no-image.png');
                                @endphp
                                <img src="{{ $imagePath }}" alt="{{ $post->post_title }}">
                                @foreach ($post->categories->take(1) as $cat)
                                    <span class="news-category-pill">{{ $cat->category_name }}</span>
                                @endforeach
                            </a>
                            <div class="news-card-body">
                                <h3 class="news-card-title">
                                    <a href="{{ route('front.post_show', $post->post_slug) }}">
                                        {{ Str::limit(strip_tags($post->post_title), 72, '...') }}
                                    </a>
                                </h3>
                                <p class="news-card-excerpt">
                                    {{ Str::limit(strip_tags($post->post_content), 110, '...') }}
                                </p>
                                <div class="news-card-footer">
                                    <div class="author-chip">
                                        <span class="author-avatar">{{ strtoupper(substr($post->user->name ?? 'A', 0, 1)) }}</span>
                                        <span class="author-name">{{ $post->user->name ?? 'Admin Madrasah' }}</span>
                                    </div>
                                    <a href="{{ route('front.post_show', $post->post_slug) }}" class="read-more-link">
                                        Baca <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state-box">
                            <div class="empty-state-icon"><i class="far fa-newspaper"></i></div>
                            <h5 class="font-weight-bold mb-1">Belum Ada Berita Terbaru</h5>
                            <p class="text-muted mb-0">Berita dan pengumuman terbaru akan segera ditampilkan di sini.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($posts->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $posts->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </section>

    {{-- 7. EKSTRAKURIKULER --}}
    <section class="section-block section-surface-alt">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-eyebrow"><i class="fas fa-palette"></i> Pengembangan Bakat</span>
                <h2 class="section-title">Program Ekstrakurikuler</h2>
                <p class="section-subtitle">
                    Wadah positif bagi peserta didik untuk menyalurkan minat, mengasah keterampilan, dan membangun jiwa kepemimpinan.
                </p>
            </div>

            <div class="row justify-content-center">
                @forelse ($extracurriculars as $ekskul)
                    <div class="col-lg-3 col-md-4 col-6 mb-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 60 }}">
                        <div class="ekskul-card">
                            <div class="ekskul-icon">
                                <i class="fa {{ $ekskul->icon ?? 'fa-users' }}"></i>
                            </div>
                            <h5>{{ $ekskul->name }}</h5>
                            <p>{{ Str::limit($ekskul->description, 75) }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state-box">
                            <div class="empty-state-icon"><i class="fas fa-users"></i></div>
                            <h5 class="font-weight-bold mb-1">Data Ekstrakurikuler Belum Tersedia</h5>
                            <p class="text-muted mb-0">Informasi kegiatan ekstrakurikuler akan segera diperbarui.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 8. GALERI & VIDEO PROFIL --}}
    <section id="galeri" class="section-block section-surface-white">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5" style="gap: 16px;" data-aos="fade-up">
                <div>
                    <span class="section-eyebrow"><i class="fas fa-images"></i> Dokumentasi</span>
                    <h2 class="section-title mb-1">Galeri & Video Profil Madrasah</h2>
                    <p class="section-subtitle">Potret suasana belajar, kegiatan siswa, serta profil singkat lingkungan madrasah kami.</p>
                </div>
                <a href="{{ route('front.gallery') }}" class="btn-brand-outline">
                    Lihat Semua Galeri <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="row align-items-stretch">
                <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="video-profile-card">
                        <div class="embed-responsive embed-responsive-16by9 flex-grow-1 bg-dark">
                            @php
                                $ytEmbed = $site_setting->youtube_link ?? 'https://www.youtube.com/embed/ScMzIvxBSi4';
                                if (str_contains($ytEmbed, 'watch?v=')) {
                                    $ytEmbed = str_replace('watch?v=', 'embed/', $ytEmbed);
                                }
                            @endphp
                            <iframe class="embed-responsive-item" src="{{ $ytEmbed }}" title="Video Profil {{ $schoolName }}" allowfullscreen loading="lazy"></iframe>
                        </div>
                        <div class="video-profile-caption">
                            <div>
                                <div class="font-weight-bold" style="font-size: 0.98rem;">
                                    <i class="fab fa-youtube text-warning mr-2"></i>Video Profil Madrasah
                                </div>
                                <small style="color: rgba(255,255,255,0.75);">Mengenal lebih dekat {{ $schoolName }}</small>
                            </div>
                            <i class="fas fa-play-circle fa-lg text-warning"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    @if (($albums ?? collect())->isNotEmpty())
                        <div class="gallery-photo-grid">
                            @foreach ($albums as $album)
                                <a href="{{ Storage::url($album->album_cover) }}"
                                   class="glightbox gallery-photo-item"
                                   data-gallery="gallery-home"
                                   data-title="{{ $album->album_title }}"
                                   data-description="{{ $album->album_description ?? '' }}">
                                    <img src="{{ Storage::url($album->album_cover) }}" alt="{{ $album->album_title }}" loading="lazy">
                                    <div class="gallery-photo-overlay">
                                        <small><i class="fas fa-expand-alt mr-1"></i> Lihat Foto</small>
                                        <h6>{{ Str::limit($album->album_title, 40) }}</h6>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state-box h-100 d-flex flex-column align-items-center justify-content-center">
                            <div class="empty-state-icon"><i class="far fa-images"></i></div>
                            <h5 class="font-weight-bold mb-1">Belum Ada Album Galeri</h5>
                            <p class="text-muted mb-0">Dokumentasi foto kegiatan madrasah akan segera diunggah.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 9. PRESTASI SISWA TERBARU --}}
    <section class="section-block section-surface-alt">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5" style="gap: 16px;" data-aos="fade-up">
                <div>
                    <span class="section-eyebrow"><i class="fas fa-trophy"></i> Hall of Fame</span>
                    <h2 class="section-title mb-1">Prestasi Siswa Terbaru</h2>
                    <p class="section-subtitle">Apresiasi atas kerja keras dan pencapaian membanggakan peserta didik kami.</p>
                </div>
                <a href="{{ route('front.achievements') }}" class="btn-brand">
                    <i class="fas fa-medal"></i> Lihat Semua Prestasi
                </a>
            </div>

            <div class="row">
                @forelse ($achievements as $prestasi)
                    <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                        <div class="achievement-home-card">
                            <div class="d-flex align-items-start justify-content-between mb-3" style="gap: 12px;">
                                <div class="medal-badge-box">
                                    <i class="fas fa-trophy"></i>
                                </div>
                                <span class="achievement-rank-pill">
                                    <i class="fas fa-award"></i> {{ $prestasi->rank }}
                                </span>
                            </div>

                            <h5 class="font-weight-bold mb-2" style="font-size: 1.04rem; line-height: 1.45;">
                                {{ $prestasi->title }}
                            </h5>

                            @if ($prestasi->event_name)
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-map-marker-alt mr-1 text-muted"></i> {{ $prestasi->event_name }}
                                </p>
                            @endif

                            <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                <div class="font-weight-bold text-dark small">
                                    <i class="fas fa-user-graduate mr-1" style="color: var(--brand-primary);"></i>
                                    {{ $prestasi->student->nama_lengkap ?? ($prestasi->student_name ?: '-') }}
                                </div>
                                <small class="text-muted font-weight-bold">
                                    {{ $prestasi->year ?? ($prestasi->date ? \Carbon\Carbon::parse($prestasi->date)->format('Y') : '') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state-box">
                            <div class="empty-state-icon"><i class="fas fa-trophy"></i></div>
                            <h5 class="font-weight-bold mb-1">Data Prestasi Belum Tersedia</h5>
                            <p class="text-muted mb-0">Daftar prestasi peserta didik akan segera diperbarui.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 10. AGENDA SEKOLAH & FAQ PPDB --}}
    <section id="agenda" class="section-block section-surface-white">
        <div class="container">
            <div class="row">
                {{-- Kolom Kiri: Agenda Sekolah --}}
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <div class="mb-4">
                        <span class="section-eyebrow"><i class="far fa-calendar-check"></i> Kalender Kegiatan</span>
                        <h2 class="section-title mb-2">Agenda Madrasah</h2>
                        <p class="text-muted mb-0">Jadwal kegiatan akademik dan acara penting yang akan berlangsung.</p>
                    </div>

                    @forelse ($agendas as $agenda)
                        <div class="agenda-item-card">
                            <div class="agenda-date-box">
                                <div class="agenda-date-month">{{ \Carbon\Carbon::parse($agenda->start_date)->translatedFormat('M') }}</div>
                                <div class="agenda-date-day">{{ \Carbon\Carbon::parse($agenda->start_date)->format('d') }}</div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="font-weight-bold mb-1" style="font-size: 1rem;">{{ $agenda->title }}</h6>
                                <div class="text-muted small d-flex flex-wrap" style="gap: 14px;">
                                    <span><i class="fas fa-map-marker-alt mr-1" style="color: var(--brand-primary);"></i> {{ $agenda->location ?? 'Lingkungan Madrasah' }}</span>
                                    <span><i class="far fa-calendar mr-1" style="color: var(--brand-gold);"></i> {{ \Carbon\Carbon::parse($agenda->start_date)->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state-box">
                            <div class="empty-state-icon"><i class="far fa-calendar-times"></i></div>
                            <h6 class="font-weight-bold mb-1">Belum Ada Agenda Terdekat</h6>
                            <p class="text-muted small mb-0">Jadwal kegiatan mendatang akan segera diumumkan.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Kolom Kanan: FAQ PPDB --}}
                <div class="col-lg-6 pl-lg-4" data-aos="fade-left">
                    <div class="mb-4">
                        <span class="section-eyebrow"><i class="fas fa-question-circle"></i> Tanya Jawab</span>
                        <h2 class="section-title mb-2">Pertanyaan Seputar PPDB</h2>
                        <p class="text-muted mb-0">Informasi yang paling sering ditanyakan oleh calon peserta didik & wali murid.</p>
                    </div>

                    <div class="accordion" id="faqAccordion">
                        @forelse ($faqs as $key => $faq)
                            <div class="faq-card">
                                <div id="headingFaq{{ $faq->id }}">
                                    <button class="faq-trigger {{ $key == 0 ? '' : 'collapsed' }}"
                                            type="button"
                                            data-toggle="collapse"
                                            data-target="#collapseFaq{{ $faq->id }}"
                                            aria-expanded="{{ $key == 0 ? 'true' : 'false' }}"
                                            aria-controls="collapseFaq{{ $faq->id }}">
                                        <span>{{ $faq->question }}</span>
                                        <span class="faq-trigger-icon"><i class="fas fa-chevron-down"></i></span>
                                    </button>
                                </div>
                                <div id="collapseFaq{{ $faq->id }}"
                                     class="collapse {{ $key == 0 ? 'show' : '' }}"
                                     aria-labelledby="headingFaq{{ $faq->id }}"
                                     data-parent="#faqAccordion">
                                    <div class="faq-answer-body">
                                        {!! nl2br(e($faq->answer)) !!}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state-box">
                                <div class="empty-state-icon"><i class="far fa-question-circle"></i></div>
                                <h6 class="font-weight-bold mb-1">Belum Ada Daftar FAQ</h6>
                                <p class="text-muted small mb-0">Hubungi panitia PPDB melalui WhatsApp untuk informasi pendaftaran.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 11. KONTAK & LOKASI --}}
    <section id="kontak" class="section-block section-surface-alt">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-eyebrow"><i class="fas fa-map-marked-alt"></i> Lokasi & Kontak</span>
                <h2 class="section-title">Kunjungi & Hubungi Kami</h2>
                <p class="section-subtitle">
                    Kami siap melayani informasi akademik, administrasi, maupun pendaftaran peserta didik baru.
                </p>
            </div>

            <div class="row align-items-stretch">
                <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="contact-info-card">
                        <h5 class="font-weight-bold mb-4">Informasi Kontak</h5>

                        <div class="contact-row">
                            <div class="contact-row-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <div class="font-weight-bold small text-dark mb-1">Alamat Madrasah</div>
                                <p class="text-muted small mb-0">
                                    {{ $site_setting->address ?? 'Alamat belum diatur' }}@if(!empty($site_setting->city)), {{ $site_setting->city }}@endif @if(!empty($site_setting->province)), {{ $site_setting->province }}@endif
                                </p>
                            </div>
                        </div>

                        <div class="contact-row">
                            <div class="contact-row-icon"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <div class="font-weight-bold small text-dark mb-1">Telepon / WhatsApp</div>
                                <p class="text-muted small mb-0">{{ $site_setting->phone ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="contact-row">
                            <div class="contact-row-icon"><i class="fas fa-envelope"></i></div>
                            <div>
                                <div class="font-weight-bold small text-dark mb-1">Email Resmi</div>
                                <p class="text-muted small mb-0">{{ $site_setting->email ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="contact-row mb-0">
                            <div class="contact-row-icon"><i class="fas fa-clock"></i></div>
                            <div>
                                <div class="font-weight-bold small text-dark mb-1">Jam Operasional</div>
                                <p class="text-muted small mb-0">{{ $site_setting->phone_hours ?? 'Senin - Sabtu, 07:00 - 14:00 WIB' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8" data-aos="fade-left">
                    @php
                        $rawMap = trim((string) ($site_setting->google_maps_embed ?? ''));
                        if ($rawMap !== '' && preg_match('/src=["\']([^"\']+)["\']/i', $rawMap, $mapMatch)) {
                            $mapSrc = trim($mapMatch[1]);
                        } elseif ($rawMap !== '') {
                            $mapSrc = $rawMap;
                        } else {
                            $mapSrc = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.044078515333!2d110.41496341477567!3d-7.868699694322847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwNTInMDcuMyJTIDExMMKwMjQnNTQuMCJF!5e0!3m2!1sid!2sid!4v1631010101010!5m2!1sid!2sid';
                        }
                    @endphp
                    <div class="map-frame-card">
                        <iframe class="w-100 h-100" style="min-height: 380px; border: 0; display: block;"
                            title="Peta Lokasi {{ $schoolName }}"
                            src="{{ $mapSrc }}"
                            allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL PENGUMUMAN PPDB (Tampil elegan 1x per sesi jika PPDB dibuka) --}}
    @if ($ppdbOpen)
        <div class="modal fade" id="promoModal" tabindex="-1" role="dialog" aria-labelledby="promoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0" style="border-radius: 24px; overflow: hidden; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);">
                    <div class="position-relative text-center text-white px-4 py-5"
                         style="background: linear-gradient(135deg, var(--brand-darker), var(--brand-primary));">
                        <button type="button" class="close text-white position-absolute" data-dismiss="modal" aria-label="Tutup"
                                style="top: 16px; right: 20px; opacity: 0.85; font-size: 1.7rem;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                             style="width: 64px; height: 64px; border-radius: 18px; background: rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.45); color: #fde68a; font-size: 1.7rem;">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <span class="badge px-3 py-1 rounded-pill mb-2" style="background: rgba(255,255,255,0.16); color: #fde68a; letter-spacing: 0.06em;">
                            PPDB ONLINE DIBUKA
                        </span>
                        <h4 class="font-weight-bold text-white mb-1" id="promoModalLabel">Penerimaan Peserta Didik Baru</h4>
                        <p class="mb-0 small" style="color: rgba(255,255,255,0.85);">
                            Tahun Pelajaran {{ $academicYear->academic_year ?? (date('Y') . '/' . (date('Y') + 1)) }}
                        </p>
                    </div>
                    <div class="p-4 text-center bg-white">
                        <h6 class="font-weight-bold text-dark mb-2">Bergabung Bersama {{ $schoolName }}</h6>
                        <p class="text-muted small mb-4">
                            Daftarkan putra-putri Anda secara mudah, cepat, dan transparan melalui portal PPDB online kami.
                        </p>
                        <a href="{{ route('register') }}" class="btn-brand btn-block mb-2">
                            <i class="fas fa-user-plus"></i> Daftar Sekarang
                        </a>
                        <button type="button" class="btn btn-link btn-sm text-muted" data-dismiss="modal">Nanti Saja</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Promo modal once per session if rendered
            const promoModal = document.getElementById('promoModal');
            if (promoModal && !sessionStorage.getItem('promoShown')) {
                setTimeout(function () {
                    $('#promoModal').modal('show');
                    sessionStorage.setItem('promoShown', 'true');
                }, 1400);
            }

            // Smooth animated counters using requestAnimationFrame
            const statsSection = document.querySelector('.stats-section');
            const counters = document.querySelectorAll('.counter');

            if (statsSection && counters.length) {
                const animateCounters = function () {
                    counters.forEach(function (counter) {
                        const target = parseInt(counter.getAttribute('data-target'), 10) || 0;
                        const duration = 1200;
                        const startTime = performance.now();

                        function step(now) {
                            const progress = Math.min((now - startTime) / duration, 1);
                            const eased = 1 - Math.pow(1 - progress, 3);
                            counter.innerText = Math.floor(eased * target).toLocaleString('id-ID');
                            if (progress < 1) {
                                requestAnimationFrame(step);
                            } else {
                                counter.innerText = target.toLocaleString('id-ID');
                            }
                        }

                        requestAnimationFrame(step);
                    });
                };

                const observer = new IntersectionObserver(function (entries, obs) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            animateCounters();
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.25 });

                observer.observe(statsSection);
            }

            // Lightbox for Gallery
            if (typeof GLightbox !== 'undefined') {
                GLightbox({
                    selector: '.glightbox',
                    touchNavigation: true,
                    loop: true
                });
            }
        });
    </script>
@endpush
