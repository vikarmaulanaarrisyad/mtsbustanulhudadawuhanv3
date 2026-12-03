@php
    $userRoleLabel = auth()->user()->getRoleNames()->first() ?? 'Administrator';
@endphp
<nav class="main-header navbar navbar-expand navbar-white navbar-light admin-modern-navbar">
    {{-- Left Controls --}}
    <ul class="navbar-nav align-items-center" style="gap: 10px;">
        <li class="nav-item">
            <a class="nav-link admin-nav-toggle" data-widget="pushmenu" href="#" role="button" aria-label="Toggle Menu">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="admin-web-shortcut">
                <i class="fas fa-globe"></i>
                <span>Lihat Website</span>
                <i class="fas fa-external-link-alt" style="font-size: 0.68rem;"></i>
            </a>
        </li>
    </ul>

    {{-- Right Controls --}}
    <ul class="navbar-nav ml-auto align-items-center">
        <li class="nav-item dropdown user-dropdown">
            <a class="nav-link d-flex align-items-center px-2 py-1" data-toggle="dropdown" href="#" style="gap: 10px;">
                <div class="position-relative">
                    @if (!empty(auth()->user()->profile_photo_path) && Storage::disk('public')->exists(auth()->user()->profile_photo_path))
                        <img src="{{ Storage::url(auth()->user()->profile_photo_path) }}" class="img-circle" alt="User"
                             style="width: 36px; height: 36px; object-fit: cover; border: 2px solid var(--adm-soft-border);">
                    @else
                        <div class="adm-avatar-chip" style="width: 36px; height: 36px; border-radius: 50%; font-size: 0.85rem;">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                    <span style="position: absolute; bottom: 0; right: 0; width: 10px; height: 10px; background: #16a34a; border: 2px solid #ffffff; border-radius: 50%;"></span>
                </div>
                <div class="d-none d-sm-block text-left" style="line-height: 1.2;">
                    <span class="d-block font-weight-bold text-dark" style="font-size: 0.86rem;">{{ auth()->user()->name }}</span>
                    <span class="badge" style="background: var(--adm-soft); color: var(--adm-primary); font-size: 0.68rem; font-weight: 700;">{{ $userRoleLabel }}</span>
                </div>
                <i class="fas fa-chevron-down text-muted" style="font-size: 0.7rem;"></i>
            </a>

            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right border-0 p-0" style="border-radius: 16px; overflow: hidden; box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14);">
                <div class="text-center text-white p-4" style="background: linear-gradient(135deg, var(--adm-darker), var(--adm-primary));">
                    @if (!empty(auth()->user()->profile_photo_path) && Storage::disk('public')->exists(auth()->user()->profile_photo_path))
                        <img src="{{ Storage::url(auth()->user()->profile_photo_path) }}" class="img-circle mb-2"
                             style="width: 58px; height: 58px; object-fit: cover; border: 2px solid rgba(255,255,255,0.6);">
                    @else
                        <div class="mx-auto mb-2 d-flex align-items-center justify-content-center font-weight-bold"
                             style="width: 54px; height: 54px; border-radius: 50%; background: rgba(255,255,255,0.18); font-size: 1.2rem;">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                    <h6 class="font-weight-bold text-white mb-0">{{ auth()->user()->name }}</h6>
                    <small style="color: rgba(255,255,255,0.8);">{{ auth()->user()->email }}</small>
                </div>
                <div class="p-2">
                    <a href="{{ route('profile.show') }}" class="dropdown-item rounded py-2 font-weight-semibold" style="font-size: 0.86rem;">
                        <i class="fas fa-user-cog mr-2" style="color: var(--adm-primary);"></i> Profil &amp; Keamanan
                    </a>
                    <a href="{{ url('/') }}" target="_blank" class="dropdown-item rounded py-2 font-weight-semibold d-sm-none" style="font-size: 0.86rem;">
                        <i class="fas fa-globe mr-2" style="color: var(--adm-primary);"></i> Lihat Website
                    </a>
                    <div class="dropdown-divider my-1"></div>
                    <a href="#" class="dropdown-item rounded py-2 text-danger font-weight-semibold" style="font-size: 0.86rem;" onclick="event.preventDefault(); document.querySelector('#form-logout').submit();">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar Aplikasi
                    </a>
                </div>
            </div>
        </li>
    </ul>

    <form action="{{ route('logout') }}" method="post" id="form-logout" class="d-none">
        @csrf
    </form>
</nav>
