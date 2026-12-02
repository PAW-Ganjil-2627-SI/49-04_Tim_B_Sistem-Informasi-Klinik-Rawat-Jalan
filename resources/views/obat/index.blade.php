@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>Data Obat</h1>
            <p>Kelola daftar obat, jenis, dosis, dan harga.</p>
        </div>

        <a href="{{ url('/dashboard') }}" class="btn btn-secondary">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-panel">
        <div class="table-heading" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h2 style="margin: 0;">Daftar Obat</h2>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="count">{{ $obats->count() }} obat</span>
                <a href="{{ route('obat.create') }}" class="btn btn-primary">Tambah Obat</a>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA OBAT</th>
                        <th>JENIS</th>
                        <th>DOSIS</th>
                        <th>HARGA</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($obats as $index => $obat)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $obat->nama_obat }}</td>
                            <td>{{ $obat->jenis_obat }}</td>
                            <td>{{ $obat->dosis }}</td>
                            <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                            <td>
                                <div class="actions" style="display: flex; gap: 6px;">
                                    <a href="{{ route('obat.edit', $obat->id) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                    <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" onsubmit="return confirm('Hapus obat {{ $obat->nama_obat }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 32px; color: #64748b;">
                                Belum ada data obat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection