@extends('layouts.app')

@section('title', 'Tambah Pengguna - KursusKu')

@section('content')

<style>
    .kk-create {
        max-width: 850px;
        margin: 30px auto;
        color: #164a78;
    }

    .kk-create-header {
        background: linear-gradient(135deg, #164a78, #3b82f6);
        padding: 28px;
        border-radius: 20px;
        color: white;
        margin-bottom: 25px;
        box-shadow: 0 8px 22px rgba(37, 99, 235, .15);
    }

    .kk-create-header h2 {
        color: white;
        font-weight: 800;
    }

    .kk-create-card {
        background: white;
        border: 1px solid #dbeafe;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(37, 99, 235, .07);
    }

    .kk-create .form-label {
        color: #164a78;
        font-weight: 650;
        margin-bottom: 8px;
    }

    .kk-create .form-control,
    .kk-create .form-select {
        border: 1px solid #cbdff3;
        border-radius: 10px;
        padding: 12px;
    }

    .kk-create .form-control:focus,
    .kk-create .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .kk-save {
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 11px 22px;
        font-weight: 650;
    }

    .kk-save:hover {
        background: #1d4ed8;
        color: white;
    }

    .kk-back {
        background: #eaf4ff;
        color: #164a78;
        border-radius: 10px;
        padding: 11px 20px;
        text-decoration: none;
        font-weight: 650;
    }

    .kk-back:hover {
        background: #dbeafe;
        color: #164a78;
    }

    .kk-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e40af;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 22px;
    }
</style>

<div class="kk-create">

    <div class="kk-create-header">
        <h2>Tambah Pengguna</h2>
        <p class="mb-0">
            Buat akun baru untuk Admin atau Operator KursusKu.
        </p>
    </div>

    <div class="kk-create-card">

        <div class="kk-info">
            <strong>Informasi:</strong>
            Isi seluruh data pengguna dengan benar.
            Password minimal 8 karakter.
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    minlength="8"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label">Role Pengguna</label>
                <select name="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>
                    <option value="operator" {{ old('role') == 'operator' ? 'selected' : '' }}>
                        Operator
                    </option>
                </select>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="kk-save">
                    Simpan Pengguna
                </button>

                <a href="{{ route('users.index') }}" class="kk-back">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
