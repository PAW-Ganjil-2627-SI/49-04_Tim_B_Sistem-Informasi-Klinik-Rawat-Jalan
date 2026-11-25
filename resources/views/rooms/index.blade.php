@extends('layouts.app')

@section('title', 'Ruangan Poli')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Ruangan Poli</h1>
            <p>Kelola ruang pelayanan Poli Gigi dan Poli Umum.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    @if (session('success'))
        <p class="auth-message is-success">{{ session('success') }}</p>
    @endif

    <div class="table-panel">
        <div class="table-heading">
            <h2>Daftar Ruangan</h2>
            <div class="table-heading-right">
                <span class="count">{{ $rooms->count() }} ruangan</span>
                <a href="{{ route('rooms.create') }}" class="btn btn-primary">Tambah Ruangan</a>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Ruangan</th>
                        <th>Kode</th>
                        <th>Jenis Poli</th>
                        <th>Gedung</th>
                        <th>Lantai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td>{{ $room->name }}</td>
                            <td>{{ $room->code }}</td>
                            <td>Poli {{ $room->poli_type }}</td>
                            <td>{{ $room->building->name }}</td>
                            <td>{{ $room->floor }}</td>
                            <td>{{ $room->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('rooms.edit', $room) }}" class="edit-button">Ubah</a>
                                    <form action="{{ route('rooms.destroy', $room) }}" method="POST"
                                          onsubmit="return confirm('Hapus ruangan ini? Alat medis akan tetap tersimpan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-button">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">Belum ada ruangan poli.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
