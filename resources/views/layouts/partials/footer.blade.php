<footer class="main-footer d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <strong>&copy; {{ date('Y') }} <a href="{{ url('/') }}" style="color: var(--adm-primary);">{{ $setting->company_name ?? 'Madrasah' }}</a>.</strong>
        Sistem Informasi Manajemen Madrasah.
    </div>
    <div class="d-none d-sm-inline-block text-muted">
        <b>Smart Madrasah</b> v2.0
    </div>
</footer>
