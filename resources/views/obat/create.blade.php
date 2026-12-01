@extends('layouts.app')

@section('title', 'Tambah Obat')

@section('content')
    <div class="page-header" style="max-width: 720px; margin: 0 auto 24px auto;">
        <div class="page-title">
            <h1>Tambah Obat</h1>
            <p>Masukkan data obat baru ke sistem klinik rawat jalan.</p>
        </div>

        <a href="{{ route('obat.index') }}" class="btn btn-secondary">
            &larr; Kembali
        </a>
    </div>

    <div class="form-panel" style="max-width: 720px; margin: 0 auto;">
        <form action="{{ route('obat.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="nama_obat">Nama Obat</label>
                <input type="text" name="nama_obat" id="nama_obat" value="{{ old('nama_obat') }}" required maxlength="100" placeholder="Contoh: Paracetamol">
                @error('nama_obat')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="jenis_obat">Jenis Obat</label>
                <select name="jenis_obat" id="jenis_obat" required>
                    <option value="">-- Pilih --</option>
                    <option value="Tablet" {{ old('jenis_obat') === 'Tablet' ? 'selected' : '' }}>Tablet</option>
                    <option value="Sirup" {{ old('jenis_obat') === 'Sirup' ? 'selected' : '' }}>Sirup</option>
                    <option value="Kapsul" {{ old('jenis_obat') === 'Kapsul' ? 'selected' : '' }}>Kapsul</option>
                </select>
                @error('jenis_obat')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="dosis">Dosis</label>
                <input type="text" name="dosis" id="dosis" value="{{ old('dosis') }}" required maxlength="100" placeholder="Contoh: 3 kali sehari">
                @error('dosis')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="harga">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" value="{{ old('harga') }}" required min="0" step="1" placeholder="Contoh: 15000">
                @error('harga')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
@endsection