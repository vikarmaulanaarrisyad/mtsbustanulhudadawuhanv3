@php
    $siteSetting = ($setting instanceof \App\Models\Setting)
        ? $setting
        : (\App\Models\Setting::first() ?? new \App\Models\Setting());

    $schoolName = $siteSetting->company_name ?: 'MTs Bustanul Huda Dawuhan';
    $schoolDesc = $siteSetting->short_description
        ?: 'Sistem Informasi Akademik, Portal Guru & Siswa, serta Layanan PPDB Online.';
    $logoUrl = $siteSetting->path_image
        ? Storage::url($siteSetting->path_image)
        : asset('/img/logo.png');
@endphp
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — {{ $schoolName }}</title>

    <link rel="icon" href="{{ $siteSetting->pwa_icon ?? ($siteSetting->path_image ? Storage::url($siteSetting->path_image) : asset('/img/favicon.png')) }}?v={{ $siteSetting->pwa_version ?? '1.0' }}" type="image/*">
    <link rel="manifest" href="/manifest.json?v={{ $siteSetting->pwa_version ?? '1.0' }}">
    <meta name="theme-color" content="{{ $siteSetting->pwa_theme_color ?? '#0b6e5e' }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $siteSetting->pwa_short_name ?? 'Madrasah' }}">
    <link rel="apple-touch-icon" href="/storage/pwa/icons/icon-192x192.png?v={{ $siteSetting->pwa_version ?? '1.0' }}">

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 4.6 & Font Awesome 6 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @stack('css_vendor')
    <link rel="stylesheet" href="{{ asset('AdminLTE') }}/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <link rel="stylesheet" href="{{ asset('AdminLTE/plugins/toastr/toastr.min.css') }}">

    <style>
        :root {
            --brand-primary: #0b6e5e;
            --brand-primary-hover: #08574a;
            --brand-deep: #05352d;
            --brand-darker: #04241e;
            --brand-soft: #e6f4f1;
            --brand-soft-border: #bfe3dc;
            --brand-gold-light: #f59e0b;
            --ink-primary: #0f172a;
            --ink-secondary: #334155;
            --ink-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background:
                radial-gradient(circle at 15% 15%, rgba(11, 110, 94, 0.12), transparent 36%),
                radial-gradient(circle at 85% 85%, rgba(245, 158, 11, 0.1), transparent 34%),
                #f1f5f9;
            color: var(--ink-secondary);
            margin: 0;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .auth-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .auth-frame {
            width: 100%;
            max-width: 1020px;
            background: #ffffff;
            border-radius: 28px;
            border: 1px solid var(--border-color);
            box-shadow: 0 28px 65px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            display: flex;
            min-height: 600px;
            animation: authFadeIn 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes authFadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Left Brand Panel */
        .auth-brand-panel {
            flex: 0 0 44%;
            background: linear-gradient(155deg, var(--brand-darker) 0%, var(--brand-deep) 52%, var(--brand-primary) 100%);
            color: #ffffff;
            padding: 40px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .auth-brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 22px 22px;
            pointer-events: none;
        }

        .auth-brand-panel::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.2), transparent 70%);
            bottom: -90px;
            right: -80px;
            pointer-events: none;
        }

        .auth-panel-inner {
            position: relative;
            z-index: 2;
        }

        .auth-back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 15px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff !important;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none !important;
            transition: all 0.25s ease;
        }

        .auth-back-link:hover {
            background: rgba(255, 255, 255, 0.22);
            transform: translateX(-2px);
        }

        .auth-logo-box {
            width: 74px;
            height: 74px;
            border-radius: 20px;
            background: #ffffff;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.22);
            margin-bottom: 22px;
        }

        .auth-logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .auth-school-title {
            font-size: 1.55rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.025em;
            line-height: 1.25;
            margin-bottom: 10px;
        }

        .auth-school-desc {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.65;
            margin-bottom: 26px;
        }

        .auth-feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .auth-feature-list li {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 0.85rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.9);
        }

        .auth-feature-list i {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(245, 158, 11, 0.2);
            color: #fde68a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            flex-shrink: 0;
        }

        .auth-panel-foot {
            position: relative;
            z-index: 2;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.62);
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        /* Right Form Panel */
        .auth-form-panel {
            flex: 1;
            padding: 44px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .auth-mobile-header {
            display: none;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border-color);
        }

        .auth-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--brand-soft);
            color: var(--brand-primary);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 99px;
            margin-bottom: 12px;
        }

        .auth-heading {
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--ink-primary);
            letter-spacing: -0.025em;
            margin-bottom: 6px;
        }

        .auth-subtext {
            font-size: 0.9rem;
            color: var(--ink-muted);
            margin-bottom: 26px;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.82rem;
            margin-bottom: 6px;
            color: var(--ink-primary);
            display: block;
        }

        .auth-input-wrap {
            position: relative;
        }

        .auth-input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.9rem;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .form-control {
            height: 48px;
            background: #f8fafc;
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            padding: 0 14px 0 42px;
            font-size: 0.92rem;
            font-weight: 500;
            color: var(--ink-primary);
            transition: all 0.22s ease;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 4px rgba(11, 110, 94, 0.11);
            background: #ffffff;
        }

        .auth-input-wrap:focus-within .auth-input-icon {
            color: var(--brand-primary);
        }

        .btn-login {
            background: var(--brand-primary);
            color: #ffffff;
            border: none;
            height: 50px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            width: 100%;
            box-shadow: 0 10px 24px rgba(11, 110, 94, 0.24);
            cursor: pointer;
        }

        .btn-login:hover {
            background: var(--brand-primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(11, 110, 94, 0.3);
            color: #ffffff;
        }

        .btn-login:disabled {
            opacity: 0.72;
            transform: none;
            cursor: not-allowed;
        }

        .text-primary-custom {
            color: var(--brand-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .text-primary-custom:hover {
            color: var(--brand-primary-hover);
            text-decoration: underline;
        }

        .custom-control-input:checked ~ .custom-control-label::before {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        @media (max-width: 991.98px) {
            .auth-frame {
                max-width: 520px;
                min-height: auto;
            }

            .auth-brand-panel {
                display: none;
            }

            .auth-mobile-header {
                display: flex;
            }

            .auth-form-panel {
                padding: 28px 24px 32px;
            }
        }
    </style>

    @stack('css')
</head>

<body>
    <div class="auth-shell">
        <div class="auth-frame">
            {{-- Left Institutional Panel (Desktop) --}}
            <div class="auth-brand-panel">
                <div class="auth-panel-inner">
                    <a href="{{ url('/') }}" class="auth-back-link">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>

                <div class="auth-panel-inner my-4">
                    <div class="auth-logo-box">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $schoolName }}">
                    </div>
                    <h2 class="auth-school-title">{{ $schoolName }}</h2>
                    <p class="auth-school-desc">{{ $schoolDesc }}</p>

                    <ul class="auth-feature-list">
                        <li>
                            <i class="fas fa-shield-alt"></i>
                            <span>Akses aman Portal Admin, Guru & Siswa</span>
                        </li>
                        <li>
                            <i class="fas fa-user-graduate"></i>
                            <span>Pendaftaran & verifikasi PPDB Online</span>
                        </li>
                        <li>
                            <i class="fas fa-laptop"></i>
                            <span>Layanan CBT, E-Rapor & Mutabaah digital</span>
                        </li>
                    </ul>
                </div>

                <div class="auth-panel-foot">
                    &copy; {{ date('Y') }} {{ $schoolName }}
                </div>
            </div>

            {{-- Right Form Panel --}}
            <div class="auth-form-panel">
                <div class="auth-mobile-header">
                    <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none" style="gap: 10px;">
                        <img src="{{ $logoUrl }}" alt="Logo" style="height: 36px; width: auto;">
                        <span class="font-weight-bold text-dark" style="font-size: 0.92rem;">{{ $schoolName }}</span>
                    </a>
                    <a href="{{ url('/') }}" class="small font-weight-bold text-primary-custom">
                        <i class="fas fa-home mr-1"></i> Beranda
                    </a>
                </div>

                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('AdminLTE') }}/plugins/jquery/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts_vendor')
    <script src="{{ asset('AdminLTE/plugins/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
    <script src="{{ asset('AdminLTE') }}/plugins/sweetalert2/sweetalert2.min.js"></script>
    @stack('scripts')
    <script>
        $('#customCheck1').on('change', function () {
            $('.password').attr('type', $(this).is(':checked') ? 'text' : 'password');
        });
    </script>

    @include('partials.pwa_install')
</body>

</html>
