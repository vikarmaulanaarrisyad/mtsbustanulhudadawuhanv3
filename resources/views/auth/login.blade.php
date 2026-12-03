@extends('layouts.guest')

@section('title', 'Masuk Portal')

@section('content')
    <div>
        <span class="auth-eyebrow">
            <i class="fas fa-lock"></i> Portal Madrasah
        </span>
        <h1 class="auth-heading">Selamat Datang Kembali</h1>
        <p class="auth-subtext">Masuk menggunakan akun Admin, Guru, Siswa, atau Pendaftar PPDB Anda.</p>

        <form id="loginForm" action="{{ route('login') }}" method="post" onsubmit="event.preventDefault(); login();">
            @csrf

            <div class="form-group mb-3">
                <label for="auth" class="form-label">Username atau Email</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-user auth-input-icon"></i>
                    <input type="text"
                           class="form-control @error('auth') is-invalid @enderror"
                           id="auth"
                           name="auth"
                           value="{{ old('auth') }}"
                           placeholder="Masukkan username atau email"
                           autocomplete="username">
                </div>
                @error('auth')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-key auth-input-icon"></i>
                    <input type="password"
                           class="form-control @error('password') is-invalid @enderror password"
                           id="password"
                           name="password"
                           placeholder="Masukkan password Anda"
                           autocomplete="current-password">
                </div>
                @error('password')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group d-flex justify-content-between align-items-center mb-4">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                    <label for="customCheck1" class="custom-control-label text-muted small" style="cursor: pointer;">
                        Tampilkan Password
                    </label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-primary-custom">Lupa Password?</a>
                @endif
            </div>

            <button type="submit" id="loginButton" class="btn btn-login">
                <span id="buttonText"><i class="fas fa-sign-in-alt mr-2"></i> Masuk Sekarang</span>
                <span id="loadingSpinner" style="display: none;">
                    <i class="fas fa-spinner fa-spin mr-2"></i> Memproses...
                </span>
            </button>

            <div class="text-center mt-4 pt-3 border-top">
                <p class="text-muted small mb-0">
                    Calon peserta didik baru belum punya akun?
                    <a href="{{ route('register') }}" class="text-primary-custom">Daftar PPDB di sini</a>
                </p>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function login() {
            let auth = $('#auth').val();
            let password = $('.password').val();

            if (!auth) {
                toastr.info('Username atau Email wajib diisi');
                $('#auth').focus();
                return;
            }

            if (!password) {
                toastr.info('Password wajib diisi');
                $('#password').focus();
                return;
            }

            const loginButton = $('#loginButton');
            const buttonText = $('#buttonText');
            const loadingSpinner = $('#loadingSpinner');

            loginButton.attr('disabled', true);
            buttonText.hide();
            loadingSpinner.show();

            $.ajax({
                type: 'POST',
                url: '{{ route('login', [], false) }}',
                data: $('#loginForm').serialize(),
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil',
                        text: 'Selamat datang kembali di portal madrasah.',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        window.location.href = '{{ route('dashboard') }}';
                    });
                },
                error: function(errors) {
                    if (errors.responseJSON) {
                        if (typeof loopErrors === 'function' && errors.responseJSON.errors) {
                            loopErrors(errors.responseJSON.errors);
                        }
                        toastr.error(errors.responseJSON.message || 'Username atau password tidak sesuai.');
                    } else {
                        toastr.error('Tidak dapat terhubung ke server. Silakan periksa koneksi internet Anda.');
                    }
                },
                complete: function() {
                    loginButton.attr('disabled', false);
                    buttonText.show();
                    loadingSpinner.hide();
                }
            });
        }
    </script>
@endpush
