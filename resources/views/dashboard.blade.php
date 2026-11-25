@extends('layouts.app')

@section('title', 'Dashboard - Sistem Informasi Klinik')

@section('content')
<div class="dashboard-simple-container">
    <div class="dashboard-head">
        <h1>Dashboard Klinik</h1>
        <p>Silakan pilih modul layanan klinik rawat jalan di bawah ini:</p>
    </div>

    <div class="four-modules-grid">
        <!-- 1. Manajemen Pasien (Meyriska) -->
        <div class="menu-box is-active-program">
            <div class="menu-box-icon" style="background:#e0f2fe; color:#0369a1;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div class="menu-box-body">
                <h3>Manajemen Pasien</h3>
                <p>Pengelolaan data pendaftaran pasien, kartu identitas, antrean pemeriksaan, dan riwayat rekam medis.</p>
            </div>
            <div class="menu-box-footer">
                <a href="{{ route('pasiens.index') }}" class="menu-box-btn is-primary">
                    Manajemen Pasien ➔
                </a>
            </div>
        </div>

        <!-- 2. Dokter & Medis (Annisa) -->
        <div class="menu-box is-active-program">
            <div class="menu-box-icon" style="background:#e8f2ed; color:#176b55;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"></path>
                    <path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"></path>
                    <circle cx="20" cy="10" r="2"></circle>
                </svg>
            </div>
            <div class="menu-box-body">
                <h3>Dokter & Medis</h3>
                <p>Pengelolaan data dokter, nomor Surat Izin Praktik (SIP), bidang spesialisasi, dan kontak tenaga medis.</p>
            </div>
            <div class="menu-box-footer">
                <a href="{{ route('dokter.index') }}" class="menu-box-btn is-primary">
                    Dokter & Medis ➔
                </a>
            </div>
        </div>

        <!-- 3. Katalog Farmasi -->
        <div class="menu-box">
            <div class="menu-box-icon" style="background:#fef3c7; color:#b45309;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"></path>
                    <path d="m8.5 8.5 7 7"></path>
                </svg>
            </div>
            <div class="menu-box-body">
                <h3>Katalog Farmasi</h3>
                <p>Pengelolaan persediaan stok obat klinik, kategori dan takaran dosis obat, serta resep apotek.</p>
            </div>
            <div class="menu-box-footer">
                <button class="menu-box-btn is-disabled" disabled>Segera Hadir</button>
            </div>
        </div>

        @if (in_array(auth()->user()->role, ['admin', 'petugas']))
            <div class="menu-box is-active-program">
                <div class="menu-box-body">
                    <h3>Lokasi Gedung</h3>
                    <p>Kelola daftar lokasi gedung, kode, alamat, dan jumlah lantai.</p>
                </div>
                <div class="menu-box-footer">
                    <a href="{{ route('buildings.index') }}" class="menu-box-btn is-primary">Kelola Lokasi Gedung ➔</a>
                </div>
            </div>

            <div class="menu-box is-active-program">
                <div class="menu-box-body">
                    <h3>Ruangan Poli</h3>
                    <p>Atur jenis poli, lokasi gedung, lantai, dan status ruangan.</p>
                </div>
                <div class="menu-box-footer">
                    <a href="{{ route('rooms.index') }}" class="menu-box-btn is-primary">Kelola Ruangan Poli ➔</a>
                </div>
            </div>

            <div class="menu-box is-active-program">
                <div class="menu-box-body">
                    <h3>Inventaris Alat Medis</h3>
                    <p>Kelola jumlah, kondisi, dan penempatan alat medis.</p>
                </div>
                <div class="menu-box-footer">
                    <a href="{{ route('equipment.index') }}" class="menu-box-btn is-primary">Kelola Alat Medis ➔</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
