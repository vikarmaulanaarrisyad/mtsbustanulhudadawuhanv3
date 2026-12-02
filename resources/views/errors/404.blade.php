@php
    try {
        $siteSetting = \App\Models\Setting::first();
    } catch (\Throwable $e) {
        $siteSetting = null;
    }

    $schoolName = $siteSetting->company_name ?? 'MTs Bustanul Huda Dawuhan';
    $logoUrl = null;
    try {
        if ($siteSetting && !empty($siteSetting->path_image_header)) {
            $logoUrl = \Illuminate\Support\Facades\Storage::url($siteSetting->path_image_header);
        } elseif ($siteSetting && !empty($siteSetting->path_image)) {
            $logoUrl = \Illuminate\Support\Facades\Storage::url($siteSetting->path_image);
        }
    } catch (\Throwable $e) {
        $logoUrl = null;
    }
    $faviconUrl = $logoUrl ?: asset('favicon.ico');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan | {{ $schoolName }}</title>
    <link rel="icon" href="{{ $faviconUrl }}" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --brand-primary: #0b6e5e;
            --brand-primary-hover: #08574a;
            --brand-deep: #05352d;
            --brand-darker: #04241e;
            --brand-soft: #e6f4f1;
            --brand-soft-border: #bfe3dc;
            --brand-gold: #d97706;
            --brand-gold-light: #f59e0b;
            --brand-gold-soft: #fef3c7;
            --ink-primary: #0f172a;
            --ink-secondary: #334155;
            --ink-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 18%, rgba(11, 110, 94, 0.12), transparent 36%),
                radial-gradient(circle at 88% 82%, rgba(245, 158, 11, 0.12), transparent 34%),
                #f8fafc;
            color: var(--ink-secondary);
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        .bg-grid {
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(15, 23, 42, 0.06) 1px, transparent 1px);
            background-size: 26px 26px;
            pointer-events: none;
            z-index: 0;
        }

        /* Minimal Institutional Header */
        .error-header {
            position: relative;
            z-index: 2;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            padding: 10px 20px;
            border-radius: 99px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            transition: all 0.25s ease;
        }

        .error-brand:hover {
            border-color: var(--brand-soft-border);
            transform: translateY(-1px);
        }

        .error-brand img {
            height: 34px;
            width: auto;
            object-fit: contain;
        }

        .error-brand-name {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--ink-primary);
            letter-spacing: -0.02em;
        }

        /* Main Stage */
        .error-main {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 20px 44px;
        }

        .error-card {
            width: 100%;
            max-width: 780px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid var(--border-color);
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
            padding: 48px 40px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .error-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--brand-deep), var(--brand-primary), var(--brand-gold-light));
        }

        /* 404 Visual Emblem */
        .error-visual {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        .error-code {
            font-size: clamp(5rem, 13vw, 7.5rem);
            font-weight: 800;
            line-height: 0.95;
            letter-spacing: -0.05em;
            background: linear-gradient(135deg, var(--brand-deep) 0%, var(--brand-primary) 55%, var(--brand-gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            user-select: none;
        }

        .error-float-badge {
            position: absolute;
            top: -8px;
            right: -28px;
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: var(--brand-gold-soft);
            border: 2px solid #ffffff;
            color: var(--brand-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            box-shadow: 0 10px 24px rgba(217, 119, 6, 0.22);
            animation: floatY 3.4s ease-in-out infinite;
        }

        @keyframes floatY {
            0%, 100% { transform: translateY(0) rotate(-6deg); }
            50% { transform: translateY(-7px) rotate(4deg); }
        }

        .error-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--brand-soft);
            color: var(--brand-primary);
            padding: 6px 15px;
            border-radius: 99px;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .error-title {
            font-size: clamp(1.45rem, 3vw, 2rem);
            font-weight: 800;
            color: var(--ink-primary);
            letter-spacing: -0.025em;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .error-desc {
            font-size: 0.98rem;
            line-height: 1.7;
            color: var(--ink-muted);
            max-width: 540px;
            margin: 0 auto 30px;
        }

        /* Action Buttons */
        .error-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 36px;
        }

        .btn-primary-brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--brand-primary);
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.92rem;
            padding: 12px 28px;
            border-radius: 99px;
            border: 1.5px solid var(--brand-primary);
            box-shadow: 0 10px 24px rgba(11, 110, 94, 0.24);
            transition: all 0.25s ease;
        }

        .btn-primary-brand:hover {
            background: var(--brand-primary-hover);
            border-color: var(--brand-primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(11, 110, 94, 0.3);
        }

        .btn-secondary-brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: #ffffff;
            color: var(--ink-secondary);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.92rem;
            padding: 12px 24px;
            border-radius: 99px;
            border: 1.5px solid var(--border-color);
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .btn-secondary-brand:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: var(--brand-soft);
            transform: translateY(-2px);
        }

        /* Quick Navigation Grid */
        .quick-section {
            border-top: 1px solid var(--border-color);
            padding-top: 26px;
        }

        .quick-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ink-muted);
            margin-bottom: 16px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .quick-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 16px 12px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid var(--border-color);
            text-decoration: none;
            color: var(--ink-primary);
            font-size: 0.84rem;
            font-weight: 700;
            transition: all 0.25s ease;
        }

        .quick-tile i {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: var(--brand-soft);
            color: var(--brand-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            transition: all 0.25s ease;
        }

        .quick-tile:hover {
            background: #ffffff;
            border-color: var(--brand-primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.06);
        }

        .quick-tile:hover i {
            background: var(--brand-primary);
            color: #ffffff;
        }

        .error-footer {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 0 20px 24px;
            font-size: 0.82rem;
            color: var(--ink-muted);
        }

        @media (max-width: 767.98px) {
            .error-card {
                padding: 36px 22px 28px;
                border-radius: 22px;
            }

            .error-float-badge {
                right: -18px;
                width: 44px;
                height: 44px;
                font-size: 1.1rem;
            }

            .quick-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .error-actions {
                flex-direction: column;
            }

            .btn-primary-brand,
            .btn-secondary-brand {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="bg-grid"></div>

    <header class="error-header">
        <a href="{{ url('/') }}" class="error-brand">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo {{ $schoolName }}">
            @else
                <i class="fas fa-school" style="color: var(--brand-primary); font-size: 1.25rem;"></i>
            @endif
            <span class="error-brand-name">{{ $schoolName }}</span>
        </a>
    </header>

    <main class="error-main">
        <div class="error-card">
            <div class="error-visual">
                <div class="error-code">404</div>
                <div class="error-float-badge" aria-hidden="true">
                    <i class="fas fa-compass"></i>
                </div>
            </div>

            <div>
                <span class="error-pill">
                    <i class="fas fa-map-signs"></i> Halaman Tidak Ditemukan
                </span>
            </div>

            <h1 class="error-title">Maaf, Halaman yang Anda Cari Tidak Tersedia</h1>
            <p class="error-desc">
                Tautan yang Anda buka mungkin sudah dipindahkan, dihapus, atau alamat URL yang diketik kurang tepat. Silakan kembali ke beranda atau pilih layanan di bawah ini.
            </p>

            <div class="error-actions">
                <a href="{{ url('/') }}" class="btn-primary-brand">
                    <i class="fas fa-home"></i> Kembali ke Beranda
                </a>
                <button type="button" onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ url('/') }}'" class="btn-secondary-brand">
                    <i class="fas fa-arrow-left"></i> Halaman Sebelumnya
                </button>
            </div>

            <div class="quick-section">
                <div class="quick-label">Atau kunjungi halaman populer kami</div>
                <div class="quick-grid">
                    <a href="{{ url('/berita') }}" class="quick-tile">
                        <i class="fas fa-newspaper"></i>
                        <span>Berita Sekolah</span>
                    </a>
                    <a href="{{ url('/ppdb/monitoring') }}" class="quick-tile">
                        <i class="fas fa-chart-bar"></i>
                        <span>Monitoring PPDB</span>
                    </a>
                    <a href="{{ url('/cek-kelulusan') }}" class="quick-tile">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Cek Kelulusan</span>
                    </a>
                    <a href="{{ url('/prestasi') }}" class="quick-tile">
                        <i class="fas fa-trophy"></i>
                        <span>Galeri Prestasi</span>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="error-footer">
        &copy; {{ date('Y') }} <strong>{{ $schoolName }}</strong>. Portal Resmi Madrasah.
    </footer>
</body>

</html>
