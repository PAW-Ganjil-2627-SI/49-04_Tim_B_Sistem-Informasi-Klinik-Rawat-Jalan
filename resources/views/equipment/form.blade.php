@extends('layouts.app')

@php($isEditing = $item->exists)

@section('title', $isEditing ? 'Ubah Alat Medis' : 'Tambah Alat Medis')

@section('content')
    <div class="page-header">
        <div class="page-title">
            <h1>{{ $isEditing ? 'Ubah Inventaris Alat' : 'Tambah Inventaris Alat' }}</h1>
            <p>Catat identitas alat, jumlah, kondisi, dan lokasi penyimpanan.</p>
        </div>
        <a href="{{ route('equipment.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="form-panel" style="max-width:720px; margin:0 auto;">
        <form action="{{ $isEditing ? route('equipment.update', $item) : route('equipment.store') }}" method="POST">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="field">
                <label for="name">Nama Alat</label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $item->name) }}" required>
                @error('name')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="code">Kode Inventaris</label>
                <input id="code" name="code" type="text" maxlength="30" value="{{ old('code', $item->code) }}" required>
                @error('code')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="category">Kategori</label>
                <input id="category" name="category" type="text" maxlength="80"
                       value="{{ old('category', $item->category) }}" required>
                @error('category')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="room_id">Lokasi Ruangan</label>
                <select id="room_id" name="room_id">
                    <option value="">Belum ditempatkan</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}"
                            @selected((string) old('room_id', $item->room_id) === (string) $room->id)>
                            {{ $room->name }} — {{ $room->building->name }}
                        </option>
                    @endforeach
                </select>
                @error('room_id')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="quantity">Jumlah</label>
                <input id="quantity" name="quantity" type="number" min="0" max="100000"
                       value="{{ old('quantity', $item->quantity ?? 1) }}" required>
                @error('quantity')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="unit">Satuan</label>
                <input id="unit" name="unit" type="text" maxlength="30"
                       value="{{ old('unit', $item->unit ?: 'unit') }}" required>
                @error('unit')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="condition">Kondisi</label>
                <select id="condition" name="condition" required>
                    @foreach ($conditions as $condition)
                        <option value="{{ $condition }}"
                            @selected(old('condition', $item->condition ?: 'baik') === $condition)>
                            {{ str_replace('_', ' ', ucfirst($condition)) }}
                        </option>
                    @endforeach
                </select>
                @error('condition')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="purchased_at">Tanggal Pembelian</label>
                <input id="purchased_at" name="purchased_at" type="date"
                       value="{{ old('purchased_at', $item->purchased_at?->format('Y-m-d')) }}">
                @error('purchased_at')<small>{{ $message }}</small>@enderror
            </div>

            <div class="field">
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes" rows="3">{{ old('notes', $item->notes) }}</textarea>
                @error('notes')<small>{{ $message }}</small>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="primary">{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Alat' }}</button>
                <a href="{{ route('equipment.index') }}" class="secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
