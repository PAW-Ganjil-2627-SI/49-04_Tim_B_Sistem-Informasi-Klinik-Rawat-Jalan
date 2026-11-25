@extends('layouts.app')

@php($isEditing = $room->exists)

@section('title', $isEditing ? 'Ubah Ruangan' : 'Tambah Ruangan')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>{{ $isEditing ? 'Ubah Ruangan Poli' : 'Tambah Ruangan Poli' }}</h1>
            <p>Tentukan jenis poli dan lokasi ruang pelayanan.</p>
        </div>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if ($buildings->isEmpty())
        <div class="empty">
            <p>Tambahkan lokasi gedung terlebih dahulu sebelum membuat ruangan.</p>
            <a href="{{ route('buildings.create') }}" class="btn btn-primary">Tambah Gedung</a>
        </div>
    @else
        <div class="form-panel" style="max-width:720px; margin:0 auto;">
            <form action="{{ $isEditing ? route('rooms.update', $room) : route('rooms.store') }}" method="POST">
                @csrf
                @if ($isEditing)
                    @method('PUT')
                @endif

                <div class="field">
                    <label for="name">Nama Ruangan</label>
                    <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $room->name) }}" required>
                    @error('name')<small>{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="code">Kode Ruangan</label>
                    <input id="code" name="code" type="text" maxlength="30" value="{{ old('code', $room->code) }}" required>
                    @error('code')<small>{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="poli_type">Jenis Poli</label>
                    <select id="poli_type" name="poli_type" required>
                        <option value="">Pilih jenis poli</option>
                        <option value="Gigi" @selected(old('poli_type', $room->poli_type) === 'Gigi')>Poli Gigi</option>
                        <option value="Umum" @selected(old('poli_type', $room->poli_type) === 'Umum')>Poli Umum</option>
                    </select>
                    @error('poli_type')<small>{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="building_id">Lokasi Gedung</label>
                    <select id="building_id" name="building_id" required>
                        <option value="">Pilih gedung</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}"
                                @selected((string) old('building_id', $room->building_id) === (string) $building->id)>
                                {{ $building->name }} ({{ $building->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('building_id')<small>{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="floor">Lantai</label>
                    <input id="floor" name="floor" type="number" min="1" max="100"
                           value="{{ old('floor', $room->floor ?: 1) }}" required>
                    @error('floor')<small>{{ $message }}</small>@enderror
                </div>

                <div class="field">
                    <label for="is_active">Status Ruangan</label>
                    <select id="is_active" name="is_active" required>
                        <option value="1" @selected((string) old('is_active', $room->exists ? (int) $room->is_active : 1) === '1')>Aktif</option>
                        <option value="0" @selected((string) old('is_active', $room->exists ? (int) $room->is_active : 1) === '0')>Nonaktif</option>
                    </select>
                    @error('is_active')<small>{{ $message }}</small>@enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary">{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Ruangan' }}</button>
                    <a href="{{ route('rooms.index') }}" class="secondary">Batal</a>
                </div>
            </form>
        </div>
    @endif
@endsection
