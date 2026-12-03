@extends('layouts.app')

@section('title', 'Manajemen Pengguna - KursusKu')

@section('content')
<style>
    .kk-users {
        max-width: 1150px;
        margin: 25px auto;
        color: #164a78;
    }

    .kk-header {
        background: linear-gradient(135deg, #164a78, #3b82f6);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(37, 99, 235, .15);
    }

    .kk-header h2 {
        color: white;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .kk-panel {
        background: white;
        border: 1px solid #dbeafe;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 5px 20px rgba(37, 99, 235, .06);
    }

    .kk-btn {
        background: #2563eb;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .kk-btn:hover {
        background: #1d4ed8;
        color: white;
    }

    .kk-table th {
        background: #eaf4ff;
        color: #164a78;
        padding: 15px;
        white-space: nowrap;
    }

    .kk-table td {
        padding: 14px;
        vertical-align: middle;
    }

    .kk-role {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .kk-admin {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .kk-operator {
        background: #dcfce7;
        color: #15803d;
    }

    .kk-action {
        padding: 7px 12px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border: none;
    }

    .kk-edit {
        background: #e0f2fe;
        color: #0369a1;
    }

    .kk-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .kk-empty {
        padding: 35px;
        text-align: center;
        color: #64748b;
    }
</style>

<div class="kk-users">

    <div class="kk-header">
        <h2>Manajemen Pengguna</h2>
        <p class="mb-0">
            Kelola akun Admin dan Operator pada sistem KursusKu.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="kk-panel">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Daftar Akun</h4>
                <p class="text-muted mb-0">
                    Total {{ $users->total() }} pengguna terdaftar.
                </p>
            </div>

            <a href="{{ route('users.create') }}" class="kk-btn">
                + Tambah Pengguna
            </a>
        </div>

        <div class="table-responsive">
            <table class="table kk-table table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $index => $user)
                        <tr>
                            <td>
                                {{ $users->firstItem() + $index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $user->name }}
                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td>
                                @if ($user->role === 'admin')
                                    <span class="kk-role kk-admin">
                                        Admin
                                    </span>
                                @else
                                    <span class="kk-role kk-operator">
                                        Operator
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $user->created_at?->format('d-m-Y') }}
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a
                                        href="{{ route('users.edit', $user->getKey()) }}"
                                        class="kk-action kk-edit">
                                        Edit
                                    </a>

                                    @if (auth()->user()->getAuthIdentifier() != $user->getKey())
                                        <form
                                            action="{{ route('users.destroy', $user->getKey()) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="kk-action kk-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kk-empty">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>

    </div>
</div>
@endsection
