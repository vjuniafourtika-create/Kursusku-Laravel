
@extends('layouts.app')

@section('title', 'Login - KursusKu')

@section('content')

<style>
    .login-card {
        border-radius: 22px;
        overflow: hidden;
        border: none;
        box-shadow: 0 12px 35px rgba(22, 75, 140, .12);
    }

    .login-header {
        background: linear-gradient(135deg, #164B8C, #287BC1);
    }

    .login-title {
        color: #164B8C;
    }

    .login-input {
        border: 1px solid #d5e5f5;
        background: #f8fbff;
    }

    .login-input:focus {
        border-color: #287BC1;
        box-shadow: 0 0 0 .2rem rgba(40, 123, 193, .15);
    }

    .login-button {
        background: #164B8C;
        border: none;
        transition: .2s;
    }

    .login-button:hover {
        background: #287BC1;
    }

    .register-section {
        background: #eff7ff;
        border: 1px solid #d5e8fb;
        border-radius: 14px;
        padding: 18px;
        margin-top: 25px;
    }

    .register-button {
        display: block;
        width: 100%;
        padding: 11px;
        border: 1px solid #287BC1;
        border-radius: 10px;
        color: #164B8C;
        background: white;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .register-button:hover {
        background: #164B8C;
        color: white;
    }
</style>

<div class="container py-5">

    <div class="row justify-content-center align-items-center">

        <div class="col-lg-5 col-md-7">

            <div class="card login-card">

                {{-- HEADER LOGIN --}}
                <div class="login-header text-center text-white p-4">

                    <div class="mb-3" style="font-size: 48px;">
                        📘
                    </div>

                    <h2 class="fw-bold mb-2">
                        Selamat Datang!
                    </h2>

                    <p class="mb-0">
                        Masuk ke akun KursusKu kamu
                    </p>

                </div>

                {{-- FORM LOGIN --}}
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">

                        <h4 class="fw-bold login-title">
                            Login Akun
                        </h4>

                        <p class="text-muted">
                            Silakan masukkan email dan password.
                        </p>

                    </div>

                    {{-- PESAN KESALAHAN --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    {{-- FORM LOGIN --}}
                    <form action="{{ route('login.store') }}" method="POST">

                        @csrf

                        {{-- EMAIL --}}
                        <div class="mb-3">

                            <label for="email" class="form-label fw-semibold">
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control form-control-lg rounded-3 login-input"
                                placeholder="Masukkan email"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-3">

                            <label for="password" class="form-label fw-semibold">
                                Password
                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control form-control-lg login-input"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    id="togglePassword"
                                    aria-label="Tampilkan password"
                                >
                                    <span id="eyeIcon">👁️</span>
                                </button>

                            </div>

                        </div>

                        {{-- REMEMBER ME --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div class="form-check">

                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="remember"
                                    name="remember"
                                    value="1"
                                >

                                <label class="form-check-label" for="remember">
                                    Remember Me
                                </label>

                            </div>

                            <a
                                href="{{ route('password.request') }}"
                                class="text-decoration-none fw-semibold"
                                style="color: #287BC1;"
                            >
                                Forgot Password?
                            </a>

                        </div>

                        {{-- TOMBOL LOGIN --}}
                        <button
                            type="submit"
                            class="btn btn-primary btn-lg w-100 rounded-3 fw-bold login-button"
                        >
                            Login Sekarang
                        </button>

                    </form>

                    {{-- BAGIAN REGISTRASI --}}
                    <div class="register-section text-center">

                        <div style="font-size: 28px;" class="mb-2">
                            ✨
                        </div>

                        <h6 class="fw-bold login-title mb-2">
                            Belum Punya Akun?
                        </h6>

                        <p class="text-muted small mb-3">
                            Daftarkan diri kamu sekarang dan pilih
                            kursus yang ingin dipelajari.
                        </p>

                        <a
                            href="{{ route('public-registration.create') }}"
                            class="register-button"
                        >
                            📝 Daftar Sekarang
                        </a>

                        <small class="text-muted d-block mt-2">
                            Pendaftaran tersedia tanpa login.
                        </small>

                    </div>

                    {{-- KEMBALI KE BERANDA --}}
                    <div class="text-center mt-4">

                        <a
                            href="{{ route('home') }}"
                            class="text-decoration-none text-muted"
                        >
                            ← Kembali ke Beranda
                        </a>

                    </div>

                </div>

            </div>

            <p class="text-center text-muted mt-4 small">
                © {{ date('Y') }} KursusKu.
                Belajar Bersama, Berkembang Bersama.
            </p>

        </div>

    </div>

</div>

{{-- SCRIPT SHOW / HIDE PASSWORD --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const password = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        toggle.addEventListener('click', function () {

            if (password.type === 'password') {

                password.type = 'text';
                eyeIcon.textContent = '🙈';
                toggle.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );

            } else {

                password.type = 'password';
                eyeIcon.textContent = '👁️';
                toggle.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );

            }

        });

    });
</script>

@endsection
