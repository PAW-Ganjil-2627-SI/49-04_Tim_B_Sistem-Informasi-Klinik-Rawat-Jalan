@extends('layouts.app')

@section('title', 'Inventaris Alat Medis')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Inventaris Alat Medis</h1>
            <p>Pantau jumlah, kondisi, dan penempatan alat medis.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    @if (session('success'))
        <p class="auth-message is-success">{{ session('success') }}</p>
    @endif

    <div class="table-panel">
        <div class="table-heading">
            <h2>Daftar Inventaris</h2>
            <div class="table-heading-right">
                <span class="count">{{ $equipment->count() }} alat</span>
                <a href="{{ route('equipment.create') }}" class="btn btn-primary">Tambah Alat</a>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Alat</th>
                        <th>Kode</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Tanggal Beli</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($equipment as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->code }}</td>
                            <td>{{ $item->category }}</td>
                            <td>
                                @if ($item->room)
                                    {{ $item->room->name }} — {{ $item->room->building->name }}
                                @else
                                    Belum ditempatkan
                                @endif
                            </td>
                            <td>{{ number_format($item->quantity, 0, ',', '.') }} {{ $item->unit }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($item->condition)) }}</td>
                            <td>{{ $item->purchased_at?->format('d M Y') ?? '—' }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('equipment.edit', $item) }}" class="edit-button">Ubah</a>
                                    <form action="{{ route('equipment.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus data alat medis ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-button">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">Belum ada inventaris alat medis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
