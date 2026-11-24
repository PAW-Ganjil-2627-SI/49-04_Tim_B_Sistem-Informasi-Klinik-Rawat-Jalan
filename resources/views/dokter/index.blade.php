@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
    @php
        $bisaKelola = in_array(auth()->user()->role, ['admin', 'petugas']);
        $bisaHapus = auth()->user()->role === 'admin';
    @endphp

    <style>
        .table-heading a.primary,
        .actions a.edit-button {
            display: inline-flex;
            align-items: center;
            border: 1px solid transparent;
            border-radius: 5px;
            font-weight: 650;
            text-decoration: none;
        }
        .table-heading a.primary { min-height: 38px; padding: 8px 13px; font-size: 14px; }
        .actions a.edit-button { min-height: 32px; padding: 5px 9px; font-size: 13px; border-color: #c8ddd2; }
    </style>

    <div class="intro" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
        <div>
            <h1>Data Dokter</h1>
            <p>Kelola data dokter, nomor SIP, spesialisasi, dan kontak.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="secondary" style="font-size:13px; padding:7px 14px; text-decoration:none;">
            ⬅ Kembali ke Dashboard
        </a>
    </div>

    @if (session('success'))
        <p class="auth-message is-success">{{ session('success') }}</p>
    @endif

    <div class="table-panel">
        <div class="table-heading">
            <h2>Daftar Dokter</h2>
            <div style="display:flex; gap:10px; align-items:center;">
                <span class="count">{{ $dokters->count() }} dokter</span>
                @if ($bisaKelola)
                    <a href="{{ route('dokter.create') }}" class="primary">Tambah Dokter</a>
                @endif
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Dokter</th>
                        <th>Nomor SIP</th>
                        <th>Spesialisasi</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        @if ($bisaKelola)
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dokters as $dokter)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $dokter->nama }}</td>
                            <td>{{ $dokter->sip }}</td>
                            <td>{{ $dokter->spesialisasi }}</td>
                            <td>{{ $dokter->nomor }}</td>
                            <td>{{ $dokter->email }}</td>
                            @if ($bisaKelola)
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('dokter.edit', $dokter) }}" class="edit-button">Ubah</a>

                                        @if ($bisaHapus)
                                            <form method="POST" action="{{ route('dokter.destroy', $dokter) }}"
                                                  onsubmit="return confirm('Yakin hapus data ini?');" style="margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-button">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">Belum ada data dokter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection