
@extends('layouts.app')

@section('content')
<style>
    .public-register {
        max-width: 850px;
        margin: 35px auto;
        padding: 0 20px 45px;
        color: #17345f;
    }

    .register-header {
        text-align: center;
        margin-bottom: 28px;
    }

    .register-header .icon {
        width: 76px;
        height: 76px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 24px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 34px;
    }

    .register-header h2 {
        font-weight: 800;
        color: #1e3a8a;
    }

    .register-header p {
        color: #64748b;
    }

    .register-card {
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 22px;
        padding: 32px;
        box-shadow: 0 12px 35px rgba(37, 99, 235, .09);
    }

    .register-card h4 {
        color: #1e40af;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .register-card label {
        font-weight: 600;
        color: #334b70;
        margin-bottom: 8px;
    }

    .register-card .form-control,
    .register-card .form-select {
        border: 1px solid #cbdcf5;
        border-radius: 11px;
        padding: 12px 14px;
        background-color: #f8fbff;
    }

    .register-card .form-control:focus,
    .register-card .form-select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .register-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 13px;
        padding: 15px;
        color: #1e40af;
        margin-bottom: 24px;
    }

    .btn-register {
        width: 100%;
        border: none;
        border-radius: 12px;
        padding: 14px;
        background: linear-gradient(135deg, #2563eb, #60a5fa);
        color: white;
        font-weight: 700;
        font-size: 16px;
        transition: .2s;
    }

    .btn-register:hover {
        background: linear-gradient(135deg, #1d4ed8, #3b82f6);
        transform: translateY(-1px);
    }

    .required {
        color: #dc2626;
    }

    @media(max-width: 576px) {
        .register-card {
            padding: 22px 17px;
        }
    }
</style>

<div class="public-register">

    <div class="register-header">
        <div class="icon">📘</div>
        <h2>Pendaftaran KursusKu</h2>
        <p>Daftarkan diri kamu dan mulai perjalanan belajar bersama KursusKu.</p>
    </div>

    <div class="register-card">

        <div class="register-info">
            <strong>Informasi Pendaftaran</strong>
            <p class="mb-0 mt-1">
                Silakan isi data dengan benar. Pilih kursus yang masih dibuka.
                Pendaftaran ini dapat dilakukan tanpa login.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('public-registration.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <h4>📚 Pilihan Kursus</h4>

            <div class="mb-4">
                <label for="course_id">
                    Pilih Kursus <span class="required">*</span>
                </label>

                <select name="course_id"
                        id="course_id"
                        class="form-select"
                        required>

                    <option value="">-- Pilih Kursus --</option>

                    @forelse($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ old('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @empty
                        <option value="" disabled>
                            Belum ada kursus yang dibuka
                        </option>
                    @endforelse

                </select>
            </div>

            <h4>👤 Data Calon Peserta</h4>

            <div class="mb-3">
                <label for="name">
                    Nama Lengkap <span class="required">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       maxlength="100"
                       required>
            </div>

            <div class="mb-3">
                <label for="email">
                    Alamat Email <span class="required">*</span>
                </label>

                <input type="email"
                       name="email"
                       id="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       maxlength="120"
                       required>
            </div>

            <div class="mb-3">
                <label for="phone">Nomor HP</label>

                <input type="tel"
                       name="phone"
                       id="phone"
                       class="form-control"
                       value="{{ old('phone') }}"
                       placeholder="Masukkan nomor HP">
            </div>

            <div class="mb-4">
                <label for="photo">Foto Peserta</label>

                <input type="file"
                       name="photo"
                       id="photo"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>
            </div>

            <button type="submit"
                    class="btn-register"
                    {{ $courses->isEmpty() ? 'disabled' : '' }}>
                Daftar Sekarang →
            </button>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}"
                   class="text-decoration-none">
                    Kembali ke Beranda
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
