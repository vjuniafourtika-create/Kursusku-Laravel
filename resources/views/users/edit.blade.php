
@extends('layouts.app')

@section('title', 'Edit Pengguna - KursusKu')

@section('content')

<style>
    .kk-edit-page {
        max-width: 850px;
        margin: 30px auto;
        color: #164a78;
    }

    .kk-edit-header {
        background: linear-gradient(135deg, #164a78, #3b82f6);
        color: white;
        padding: 28px;
        border-radius: 20px;
        margin-bottom: 25px;
        box-shadow: 0 8px 22px rgba(37, 99, 235, .15);
    }

    .kk-edit-header h2 {
        color: white;
        font-weight: 800;
    }

    .kk-edit-card {
        background: white;
        border: 1px solid #dbeafe;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(37, 99, 235, .07);
    }

    .kk-edit-page .form-label {
        color: #164a78;
        font-weight: 650;
        margin-bottom: 8px;
    }

    .kk-edit-page .form-control,
    .kk-edit-page .form-select {
        border: 1px solid #cbdff3;
        border-radius: 10px;
        padding: 12px;
    }

    .kk-edit-page .form-control:focus,
    .kk-edit-page .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .kk-update-btn {
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 11px 22px;
        font-weight: 650;
    }

    .kk-update-btn:hover {
        background: #1d4ed8;
        color: white;
    }

    .kk-back-btn {
        background: #eaf4ff;
        color: #164a78;
        border-radius: 10px;
        padding: 11px 20px;
        text-decoration: none;
        font-weight: 650;
    }

    .kk-back-btn:hover {
        background: #dbeafe;
        color: #164a78;
    }

    .kk-edit-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e40af;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 22px;
    }
</style>

<div class="kk-edit-page">

    <div class="kk-edit-header">
        <h2>Edit Pengguna</h2>
        <p class="mb-0">
            Perbarui informasi akun pengguna KursusKu.
        </p>
    </div>

    <div class="kk-edit-card">

        <div class="kk-edit-info">
            <strong>Informasi:</strong>
            Kosongkan bagian password jika tidak ingin mengganti password lama.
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

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('users.update', $user->getKey()) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $user->email) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Kosongkan jika tidak ingin mengganti"
                    minlength="8">
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    minlength="8">
            </div>

            <div class="mb-4">
                <label class="form-label">Role Pengguna</label>

                <select name="role" class="form-select" required>
                    <option value="admin"
                        {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="operator"
                        {{ old('role', $user->role) == 'operator' ? 'selected' : '' }}>
                        Operator
                    </option>
                </select>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="kk-update-btn">
                    Simpan Perubahan
                </button>

                <a href="{{ route('users.index') }}" class="kk-back-btn">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
