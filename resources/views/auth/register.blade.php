@extends('layouts.guest')

@section('title', 'Daftar Akun PPDB')

@section('content')
    <div>
        <span class="auth-eyebrow">
            <i class="fas fa-user-plus"></i> Pendaftaran PPDB Online
        </span>
        <h1 class="auth-heading">Buat Akun Pendaftar</h1>
        <p class="auth-subtext">Lengkapi data akun di bawah ini untuk memulai pengisian formulir pendaftaran peserta didik baru.</p>

        <form id="registerForm" action="{{ route('register') }}" method="post" onsubmit="event.preventDefault(); daftar();">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <div class="auth-input-wrap">
                            <i class="fas fa-id-card auth-input-icon"></i>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Nama sesuai ijazah"
                                   autocomplete="name">
                        </div>
                        @error('name')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="auth-input-wrap">
                            <i class="fas fa-at auth-input-icon"></i>
                            <input type="text"
                                   class="form-control @error('username') is-invalid @enderror"
                                   id="username"
                                   name="username"
                                   value="{{ old('username') }}"
                                   placeholder="Buat username unik"
                                   autocomplete="username">
                        </div>
                        @error('username')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <div class="auth-input-wrap">
                    <i class="fas fa-envelope auth-input-icon"></i>
                    <input type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com"
                           autocomplete="email">
                </div>
                @error('email')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="auth-input-wrap">
                            <i class="fas fa-lock auth-input-icon"></i>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror password"
                                   id="password"
                                   name="password"
                                   placeholder="Minimal 8 karakter"
                                   autocomplete="new-password">
                        </div>
                        @error('password')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div class="auth-input-wrap">
                            <i class="fas fa-check-double auth-input-icon"></i>
                            <input type="password"
                                   class="form-control @error('password_confirmation') is-invalid @enderror password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Ulangi password"
                                   autocomplete="new-password">
                        </div>
                        @error('password_confirmation')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group d-flex justify-content-between align-items-center mb-4">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                    <label for="customCheck1" class="custom-control-label text-muted small" style="cursor: pointer;">
                        Tampilkan Password
                    </label>
                </div>
            </div>

            <button type="submit" id="daftarButton" class="btn btn-login">
                <span id="buttonText"><i class="fas fa-user-plus mr-2"></i> Daftar Akun Sekarang</span>
                <span id="loadingSpinner" style="display: none;">
                    <i class="fas fa-spinner fa-spin mr-2"></i> Memproses...
                </span>
            </button>

            <div class="text-center mt-4 pt-3 border-top">
                <p class="text-muted small mb-0">
                    Sudah punya akun pendaftaran?
                    <a href="{{ route('login') }}" class="text-primary-custom">Masuk di sini</a>
                </p>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function daftar() {
            let name = $('#name').val();
            let username = $('#username').val();
            let email = $('#email').val();
            let password = $('#password').val();

            if (!name) {
                toastr.info('Nama lengkap wajib diisi');
                $('#name').focus();
                return;
            }

            if (!username) {
                toastr.info('Username wajib diisi');
                $('#username').focus();
                return;
            }

            if (!email) {
                toastr.info('Email wajib diisi');
                $('#email').focus();
                return;
            }

            if (!password) {
                toastr.info('Password wajib diisi');
                $('#password').focus();
                return;
            }

            const daftarButton = $('#daftarButton');
            const buttonText = $('#buttonText');
            const loadingSpinner = $('#loadingSpinner');

            daftarButton.attr('disabled', true);
            buttonText.hide();
            loadingSpinner.show();

            $.ajax({
                type: 'POST',
                url: '{{ route('register', [], false) }}',
                data: $('#registerForm').serialize(),
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pendaftaran Akun Berhasil',
                        text: 'Akun Anda telah dibuat. Mengarahkan ke dashboard PPDB...',
                        showConfirmButton: false,
                        timer: 2200
                    }).then(() => {
                        window.location.href = '{{ route('dashboard') }}';
                    });
                },
                error: function(errors) {
                    if (errors.responseJSON) {
                        if (typeof loopErrors === 'function' && errors.responseJSON.errors) {
                            loopErrors(errors.responseJSON.errors);
                        }
                        toastr.error(errors.responseJSON.message || 'Periksa kembali data yang Anda masukkan.');
                    } else {
                        toastr.error('Tidak dapat terhubung ke server. Silakan periksa koneksi internet Anda.');
                    }
                },
                complete: function() {
                    daftarButton.attr('disabled', false);
                    buttonText.show();
                    loadingSpinner.hide();
                }
            });
        }
    </script>
@endpush
