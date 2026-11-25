@extends('layouts.app')

@section('title', 'Lokasi Gedung')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Lokasi Gedung</h1>
            <p>Kelola daftar gedung dan jumlah ruangan yang terdaftar.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    @if (session('success'))
        <p class="auth-message is-success">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="auth-message">{{ session('error') }}</p>
    @endif

    <div class="table-panel">
        <div class="table-heading">
            <h2>Daftar Gedung</h2>
            <div class="table-heading-right">
                <span class="count">{{ $buildings->count() }} gedung</span>
                <a href="{{ route('buildings.create') }}" class="btn btn-primary">Tambah Gedung</a>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Gedung</th>
                        <th>Kode</th>
                        <th>Alamat</th>
                        <th>Lantai</th>
                        <th>Ruangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($buildings as $building)
                        <tr>
                            <td>{{ $building->name }}</td>
                            <td>{{ $building->code }}</td>
                            <td>{{ $building->address ?: '—' }}</td>
                            <td>{{ $building->floor_count }}</td>
                            <td>{{ $building->rooms_count }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('buildings.edit', $building) }}" class="edit-button">Ubah</a>
                                    <form action="{{ route('buildings.destroy', $building) }}" method="POST"
                                          onsubmit="return confirm('Hapus lokasi gedung ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-button">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">Belum ada lokasi gedung.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
