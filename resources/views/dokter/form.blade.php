@extends('layouts.app')

@section('title', $dokter->exists ? 'Ubah Dokter' : 'Tambah Dokter')

@section('content')
    <style>
        .form-actions a.secondary {
            display: inline-flex;
            align-items: center;
            min-height: 38px;
            padding: 8px 13px;
            border: 1px solid var(--line);
            border-radius: 5px;
            font-size: 14px;
            font-weight: 650;
            text-decoration: none;
        }
        .field small {
            display: block;
            margin-top: 5px;
            color: var(--red);
            font-size: 12px;
        }
    </style>

    <div class="form-panel" style="max-width:520px; margin:0 auto;">
        <h2>{{ $dokter->exists ? 'Ubah Data Dokter' : 'Tambah Data Dokter' }}</h2>

        <form method="POST"
              action="{{ $dokter->exists ? route('dokter.update', $dokter) : route('dokter.store') }}">
            @csrf
            @if ($dokter->exists)
                @method('PUT')
            @endif

            @php
                $fields = [
                    'nama'         => 'Nama Dokter',
                    'sip'          => 'Nomor SIP',
                    'spesialisasi' => 'Spesialisasi',
                    'nomor'        => 'Telepon',
                    'email'        => 'Email',
                ];
            @endphp

            @foreach ($fields as $name => $label)
                <div class="field">
                    <label for="{{ $name }}">{{ $label }}</label>
                    <input type="{{ $name === 'email' ? 'email' : 'text' }}"
                           id="{{ $name }}"
                           name="{{ $name }}"
                           value="{{ old($name, $dokter->$name) }}">
                    @error($name)
                        <small>{{ $message }}</small>
                    @enderror
                </div>
            @endforeach

            <div class="form-actions">
                <button type="submit" class="primary">{{ $dokter->exists ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a href="{{ route('dokter.index') }}" class="secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection