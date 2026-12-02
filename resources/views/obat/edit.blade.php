@extends('layouts.app')

@section('title', 'Ubah Obat')

@section('content')
    <div class="page-header" style="max-width: 720px; margin: 0 auto 24px auto;">
        <div class="page-title">
            <h1>Ubah Obat</h1>
            <p>Perbarui data obat <strong>{{ $obat->nama_obat }}</strong>.</p>
        </div>

        <a href="{{ route('obat.index') }}" class="btn btn-secondary">
            &larr; Kembali
        </a>
    </div>

    <div class="form-panel" style="max-width: 720px; margin: 0 auto;">
        <form action="{{ route('obat.update', $obat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="nama_obat">Nama Obat</label>
                <input type="text" name="nama_obat" id="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required maxlength="100">
                @error('nama_obat')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="jenis_obat">Jenis Obat</label>
                <select name="jenis_obat" id="jenis_obat" required>
                    <option value="">-- Pilih --</option>
                    <option value="Tablet" {{ old('jenis_obat', $obat->jenis_obat) === 'Tablet' ? 'selected' : '' }}>Tablet</option>
                    <option value="Sirup" {{ old('jenis_obat', $obat->jenis_obat) === 'Sirup' ? 'selected' : '' }}>Sirup</option>
                    <option value="Kapsul" {{ old('jenis_obat', $obat->jenis_obat) === 'Kapsul' ? 'selected' : '' }}>Kapsul</option>
                </select>
                @error('jenis_obat')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="dosis">Dosis</label>
                <input type="text" name="dosis" id="dosis" value="{{ old('dosis', $obat->dosis) }}" required maxlength="100">
                @error('dosis')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="harga">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" value="{{ old('harga', $obat->harga) }}" required min="0" step="1">
                @error('harga')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection