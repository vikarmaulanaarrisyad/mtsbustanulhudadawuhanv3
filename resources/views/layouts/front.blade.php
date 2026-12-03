@php
    $siteSetting = ($setting instanceof \App\Models\Setting)
        ? $setting
        : (\App\Models\Setting::first() ?? new \App\Models\Setting());

    $schoolName = $siteSetting->company_name ?: 'MTs Bustanul Huda Dawuhan';
    $schoolDesc = $siteSetting->short_description
        ?: 'Portal resmi ' . $schoolName . ' — Membangun generasi cerdas, berakhlak mulia, dan berdaya saing.';
    $logoUrl = $siteSetting->path_image_header
        ? Storage::url($siteSetting->path_image_header)
        : ($siteSetting->path_image ? Storage::url($siteSetting->path_image) : asset('favicon.ico'));
    $faviconUrl = $siteSetting->path_image
        ? Storage::url($siteSetting->path_image)
        : asset('favicon.ico');

    $waDigits = preg_replace('/[^0-9]/', '', $siteSetting->phone ?? '');
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62' . substr($waDigits, 1);
    }

    $fbLink = ($siteSetting->fanpage_link && $siteSetting->fanpage_link !== '-') ? $siteSetting->fanpage_link : ($siteSetting->facebook ?? null);
    $igLink = ($siteSetting->instagram_link && $siteSetting->instagram_link !== '-') ? $siteSetting->instagram_link : ($siteSetting->instagram ?? null);
    $twLink = ($siteSetting->twitter_link && $siteSetting->twitter_link !== '-') ? $siteSetting->twitter_link : ($siteSetting->twitter ?? null);
    $ytLink = ($siteSetting->youtube_link && $siteSetting->youtube_link !== '-') ? $siteSetting->youtube_link : null;
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title')@yield('title') — @endif{{ $schoolName }}</title>
    <meta name="description" content="{{ $schoolDesc }}">
    @if($siteSetting->keyword)
        <meta name="keywords" content="{{ $siteSetting->keyword }}">
    @endif

    {{-- Favicon --}}
    <link rel="icon" href="{{ $faviconUrl }}" type="image/png">

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Core Libraries --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
    <link rel="stylesheet" href="{{ asset('AdminLTE/plugins/sweetalert2/sweetalert2.min.css') }}">

    {{-- Unified Frontend Design System --}}
    <link rel="stylesheet" href="{{ asset('css/frontend.css') }}?v=2.3">

    {{-- PWA Meta Tags --}}
    <link rel="manifest" href="/manifest.json?v={{ $siteSetting->pwa_version ?? '1.0.0' }}">
    <meta name="theme-color" content="{{ $siteSetting->pwa_theme_color ?? '#0b6e5e' }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="{{ $siteSetting->pwa_short_name ?? 'Madrasah' }}">
    <link rel="apple-touch-icon" href="/storage/pwa/icons/icon-192x192.png">

    @stack('css')
</head>

<body>
    {{-- Reading Progress Bar --}}
    <div class="progress-container">
        <div class="progress-bar-read" id="readingProgressBar"></div>
    </div>

    {{-- Institutional Topbar (Desktop) --}}
    <div class="school-topbar d-none d-lg-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="school-topbar-list">
                    @if($siteSetting->phone)
                        <a href="tel:{{ $siteSetting->phone }}" class="school-topbar-item">
                            <i class="fas fa-phone-alt"></i>
                            <span>{{ $siteSetting->phone }}</span>
                        </a>
                    @endif
                    @if($siteSetting->email)
                        <a href="mailto:{{ $siteSetting->email }}" class="school-topbar-item">
                            <i class="fas fa-envelope"></i>
                            <span>{{ $siteSetting->email }}</span>
                        </a>
                    @endif
                    <span class="school-topbar-item">
                        <i class="fas fa-clock"></i>
                        <span>{{ $siteSetting->phone_hours ?: 'Senin - Sabtu, 07:00 - 14:00 WIB' }}</span>
                    </span>
                </div>

                <div class="d-flex align-items-center" style="gap: 10px;">
                    <a href="{{ route('verify.index') }}" class="topbar-pill-link" style="background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.22); color: #ffffff !important;">
                        <i class="fas fa-shield-alt"></i> Verifikasi Dokumen
                    </a>
                    <a href="{{ route('front.ppdb_monitoring') }}" class="topbar-pill-link">
                        <i class="fas fa-chart-line"></i> Monitoring PPDB
                    </a>
                    <div class="school-topbar-social">
                        @if($fbLink)
                            <a href="{{ $fbLink }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        @endif
                        @if($igLink)
                            <a href="{{ $igLink }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        @endif
                        @if($twLink)
                            <a href="{{ $twLink }}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        @endif
                        @if($ytLink)
                            <a href="{{ $ytLink }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sticky Main Navigation --}}
    <nav class="navbar navbar-expand-lg sticky-top site-navbar" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ $logoUrl }}" alt="Logo {{ $schoolName }}" class="logo-image">
                <div class="brand-text-wrap">
                    <span class="brand-name">{{ $schoolName }}</span>
                    <span class="brand-subtitle">
                        {{ $siteSetting->nsm ? 'NSM: ' . $siteSetting->nsm : 'Madrasah Tsanawiyah Unggulan' }}
                    </span>
                </div>
            </a>

            <button class="navbar-toggler-modern d-lg-none" type="button" id="mobileMenuToggle" aria-label="Buka Menu Navigasi" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>

            {{-- Mobile Backdrop --}}
            <div class="offcanvas-overlay" id="offcanvasOverlay"></div>

            @php
                $menus = App\Models\Menu::where('menu_parent_id', 0)
                    ->whereNotIn('menu_title', ['Beranda', 'Login'])
                    ->orderBy('menu_position')
                    ->get();
            @endphp

            <div class="collapse navbar-collapse offcanvas-menu" id="navbar1">
                <div class="offcanvas-drawer-header">
                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <img src="{{ $logoUrl }}" alt="Logo" style="height: 32px; width: auto;">
                        <span class="font-weight-bold text-dark" style="font-size: 0.92rem;">Menu Navigasi</span>
                    </div>
                    <button type="button" class="offcanvas-close-btn" id="mobileMenuClose" aria-label="Tutup Menu">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('/') }}">
                            <span><i class="fas fa-home d-lg-none mr-2 text-muted"></i>Beranda</span>
                        </a>
                    </li>

                    @include('layouts.partials.frontend-menu', ['menus' => $menus])

                    <li class="nav-item {{ request()->routeIs('front.teachers*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('front.teachers') }}">
                            <span><i class="fas fa-chalkboard-teacher d-lg-none mr-2 text-muted"></i>Guru & Staf</span>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->routeIs('public.graduation*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('public.graduation') }}">
                            <span><i class="fas fa-graduation-cap d-lg-none mr-2 text-muted"></i>Cek Kelulusan</span>
                        </a>
                    </li>

                    <li class="nav-item nav-cta-item ml-lg-2">
                        @auth
                            <a class="btn-nav-portal" href="{{ url('/dashboard') }}">
                                <i class="fas fa-th-large"></i> Dashboard
                            </a>
                        @else
                            <a class="btn-nav-portal" href="{{ url('/login') }}">
                                <i class="fas fa-sign-in-alt"></i> Portal Login
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    <main class="front-main">
        @yield('content')
    </main>

    {{-- Institutional Footer --}}
    <footer class="site-footer">
        <div class="container">
            <div class="row">
                {{-- Column 1: Identity --}}
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="footer-brand">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $schoolName }}">
                        <div>
                            <h5 class="footer-brand-title">{{ $schoolName }}</h5>
                            @if($siteSetting->nsm)
                                <small style="color: #fde68a; font-weight: 600;">NSM: {{ $siteSetting->nsm }}</small>
                            @endif
                        </div>
                    </div>
                    <p style="font-size: 0.9rem; line-height: 1.75; color: rgba(255,255,255,0.76);">
                        {{ $schoolDesc }}
                    </p>
                    <div class="footer-social-list">
                        @if($fbLink)
                            <a href="{{ $fbLink }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        @endif
                        @if($igLink)
                            <a href="{{ $igLink }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        @endif
                        @if($twLink)
                            <a href="{{ $twLink }}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        @endif
                        @if($ytLink)
                            <a href="{{ $ytLink }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        @endif
                    </div>
                </div>

                {{-- Column 2: Quick Navigation --}}
                <div class="col-lg-2 col-md-6 col-6 mb-4 mb-lg-0">
                    <h6 class="footer-heading">Navigasi</h6>
                    <ul class="footer-links">
                        <li><a href="{{ url('/') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Beranda</a></li>
                        <li><a href="{{ route('front.berita') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Berita Sekolah</a></li>
                        <li><a href="{{ route('front.teachers') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Guru & Staf</a></li>
                        <li><a href="{{ route('front.achievements') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Prestasi Siswa</a></li>
                        <li><a href="{{ route('front.gallery') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Galeri Kegiatan</a></li>
                        <li><a href="{{ url('/#agenda') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Agenda Madrasah</a></li>
                    </ul>
                </div>

                {{-- Column 3: Digital Services --}}
                <div class="col-lg-3 col-md-6 col-6 mb-4 mb-lg-0">
                    <h6 class="footer-heading">Layanan Digital</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('register') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Pendaftaran PPDB</a></li>
                        <li><a href="{{ route('front.ppdb_check') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Cek Status PPDB</a></li>
                        <li><a href="{{ route('front.ppdb_monitoring') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Monitoring Seleksi</a></li>
                        <li><a href="{{ route('public.graduation') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Cek Kelulusan & SKL</a></li>
                        <li><a href="{{ route('verify.index') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Verifikasi Dokumen</a></li>
                        <li><a href="{{ url('/login') }}"><i class="fas fa-chevron-right" style="font-size: 0.65rem;"></i> Portal Guru & Siswa</a></li>
                    </ul>
                </div>

                {{-- Column 4: Contact --}}
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-heading">Hubungi Kami</h6>
                    <ul class="footer-contact-list">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>
                                {{ $siteSetting->address ?: 'Alamat madrasah belum diatur' }}@if($siteSetting->city), {{ $siteSetting->city }}@endif @if($siteSetting->province), {{ $siteSetting->province }}@endif
                            </span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <span>{{ $siteSetting->phone ?: '-' }}</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>{{ $siteSetting->email ?: '-' }}</span>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>{{ $siteSetting->phone_hours ?: '07:00 - 14:00 WIB' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-left" style="gap: 8px;">
                <div>
                    &copy; {{ date('Y') }} <strong class="text-white">{{ $schoolName }}</strong>. Seluruh hak cipta dilindungi.
                </div>
                <div>
                    Sistem Informasi & Portal Digital Madrasah
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating Assistant Buttons --}}
    <div class="floating-container no-print">
        @if($waDigits)
            <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode('Halo Admin ' . $schoolName . ', saya ingin bertanya mengenai informasi sekolah/PPDB.') }}"
                target="_blank" rel="noopener" class="floating-btn btn-whatsapp" aria-label="Chat WhatsApp Admin">
                <div class="wa-tooltip" id="waHint">Butuh bantuan? Chat Admin</div>
                <i class="fab fa-whatsapp"></i>
            </a>
        @endif
        <a href="#" class="floating-btn btn-back-top" id="backToTop" aria-label="Kembali ke atas">
            <i class="fas fa-arrow-up"></i>
        </a>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('AdminLTE/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        (function () {
            // Mobile Offcanvas Drawer
            const toggleBtn = document.getElementById('mobileMenuToggle');
            const closeBtn = document.getElementById('mobileMenuClose');
            const mobileMenu = document.getElementById('navbar1');
            const overlay = document.getElementById('offcanvasOverlay');

            function closeDrawer() {
                mobileMenu?.classList.remove('show');
                overlay?.classList.remove('active');
                toggleBtn?.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }

            function openDrawer() {
                mobileMenu?.classList.add('show');
                overlay?.classList.add('active');
                toggleBtn?.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
            }

            toggleBtn?.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    mobileMenu.classList.contains('show') ? closeDrawer() : openDrawer();
                }
            });

            closeBtn?.addEventListener('click', closeDrawer);
            overlay?.addEventListener('click', closeDrawer);

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) {
                    closeDrawer();
                }
            });

            // Mobile submenu toggle support
            document.querySelectorAll('.offcanvas-menu .dropdown-submenu > .dropdown-toggle').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    if (window.innerWidth < 992) {
                        e.preventDefault();
                        e.stopPropagation();
                        const subMenu = this.nextElementSibling;
                        if (subMenu) {
                            subMenu.classList.toggle('show');
                        }
                    }
                });
            });

            // Scroll: Navbar shadow, Reading Progress Bar, Back-to-Top
            const navbar = document.getElementById('mainNavbar');
            const progressBar = document.getElementById('readingProgressBar');
            const backToTop = document.getElementById('backToTop');

            function onScroll() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;

                if (navbar) {
                    navbar.classList.toggle('is-scrolled', scrollTop > 24);
                }

                if (progressBar && docHeight > 0) {
                    const pct = Math.min(100, Math.max(0, (scrollTop / docHeight) * 100));
                    progressBar.style.width = pct + '%';
                }

                if (backToTop) {
                    backToTop.classList.toggle('show', scrollTop > 320);
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            backToTop?.addEventListener('click', function (e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // Subtle WA tooltip hint once
            const waHint = document.getElementById('waHint');
            if (waHint && !sessionStorage.getItem('waHintShown')) {
                setTimeout(function () {
                    waHint.classList.add('show-hint');
                    sessionStorage.setItem('waHintShown', '1');
                    setTimeout(function () {
                        waHint.classList.remove('show-hint');
                    }, 4200);
                }, 3500);
            }

            // Initialize AOS
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 650,
                    once: true,
                    offset: 40,
                    easing: 'ease-out-cubic'
                });
            }
        })();
    </script>

    @stack('scripts')
    @stack('js')

    {{-- PWA Registration & Active Version Check --}}
    @include('partials.pwa_install')
</body>

</html>
