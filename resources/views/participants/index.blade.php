
@extends('layouts.app')

@section('content')

<style>
    .participant-page {
        padding: 30px 15px;
        color: #1e3a5f;
    }

    .participant-header {
        background: linear-gradient(135deg, #dbeafe, #eff6ff);
        border: 1px solid #bfdbfe;
        border-radius: 20px;
        padding: 28px;
        margin-bottom: 25px;
    }

    .participant-header h2 {
        color: #1e40af;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .participant-header p {
        color: #64748b;
        margin-bottom: 0;
    }

    .participant-card {
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 8px 25px rgba(37, 99, 235, .07);
    }

    .participant-card h5 {
        color: #1e40af;
        font-weight: 700;
    }

    .participant-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .participant-table thead th {
        background: #eff6ff;
        color: #1e40af;
        padding: 15px;
        font-size: 13px;
        border-bottom: 1px solid #dbeafe;
        white-space: nowrap;
    }

    .participant-table tbody td {
        padding: 14px 15px;
        border-bottom: 1px solid #eaf1fb;
        vertical-align: middle;
        color: #475569;
    }

    .participant-table tbody tr:hover {
        background: #f8fbff;
    }

    .participant-photo {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #dbeafe;
    }

    .participant-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #dbeafe;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .participant-name {
        color: #1e3a8a;
        font-weight: 700;
    }

    .participant-number {
        background: #eff6ff;
        color: #2563eb;
        padding: 5px 10px;
        border-radius: 8px;
        font-weight: 700;
    }

    .empty-participants {
        padding: 45px 15px;
        text-align: center;
        color: #64748b;
    }

    .empty-participants .empty-icon {
        font-size: 42px;
        margin-bottom: 12px;
    }

    @media(max-width: 768px) {
        .participant-card {
            padding: 15px;
        }
    }
</style>

<div class="container participant-page">

    <div class="participant-header">
        <h2>👥 Data Peserta Kursus</h2>
        <p>
            Kelola dan lihat informasi peserta yang telah mendaftar
            pada program kursus KursusKu.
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

    <div class="participant-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h5 class="mb-1">Daftar Peserta</h5>
                <small class="text-muted">
                    Informasi peserta yang tersimpan di sistem.
                </small>
            </div>

            <span class="participant-number">
                Total: {{ $participants->count() }} Peserta
            </span>
        </div>

        <div class="table-responsive">

            <table class="participant-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Nomor HP</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($participants as $index => $participant)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                @if($participant->photo)
                                    <img
                                        src="{{ asset('storage/' . $participant->photo) }}"
                                        alt="Foto {{ $participant->name }}"
                                        class="participant-photo"
                                    >
                                @else
                                    <div class="participant-avatar">
                                        👤
                                    </div>
                                @endif
                            </td>

                            <td>
                                <span class="participant-name">
                                    {{ $participant->name }}
                                </span>
                            </td>

                            <td>{{ $participant->email }}</td>

                            <td>
                                {{ $participant->phone ?? '-' }}
                            </td>

                            <td>
                                {{ $participant->created_at
                                    ? $participant->created_at->format('d/m/Y')
                                    : '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-participants">
                                    <div class="empty-icon">📋</div>
                                    <h5>Belum Ada Peserta</h5>
                                    <p class="mb-0">
                                        Data peserta akan tampil di sini
                                        setelah pengunjung melakukan pendaftaran.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
