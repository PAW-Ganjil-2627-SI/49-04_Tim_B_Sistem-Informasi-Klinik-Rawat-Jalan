@extends('layouts.app')

@php($isEditing = $building->exists)

@section('title', $isEditing ? 'Ubah Gedung' : 'Tambah Gedung')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>{{ $isEditing ? 'Ubah Lokasi Gedung' : 'Tambah Lokasi Gedung' }}</h1>
            <p>Isi identitas dan alamat lokasi gedung klinik.</p>
        </div>
        <a href="{{ route('buildings.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="form-panel" style="max-width:720px; margin:0 auto;">
        <form action="{{ $isEditing ? route('buildings.update', $building) : route('buildings.store') }}" method="POST">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="field">
                <label for="name">Nama Gedung</label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $building->name) }}" required>
                @error('name')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="code">Kode Gedung</label>
                <input id="code" name="code" type="text" maxlength="30" value="{{ old('code', $building->code) }}" required>
                @error('code')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="address">Alamat</label>
                <textarea id="address" name="address" rows="3">{{ old('address', $building->address) }}</textarea>
                @error('address')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="floor_count">Jumlah Lantai</label>
                <input id="floor_count" name="floor_count" type="number" min="1" max="100"
                       value="{{ old('floor_count', $building->floor_count ?: 1) }}" required>
                @error('floor_count')<small>{{ $message }}</small>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="primary">{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Gedung' }}</button>
                <a href="{{ route('buildings.index') }}" class="secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
