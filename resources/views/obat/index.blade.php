<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Obat | Farmasi</title>
    <style>
        :root {
            --primary: #14532d;
            --primary-hover: #166534;
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --danger: #dc2626;
            --warning: #d97706;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body { background: var(--bg); color: var(--text); line-height: 1.5; }
        header { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1rem 2rem; }
        .header-content { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .brand { font-weight: 700; font-size: 1.15rem; color: var(--primary); }
        .nav-links { display: flex; gap: 0.75rem; align-items: center; }
        .btn-outline { text-decoration: none; color: var(--text); border: 1px solid var(--border); padding: 0.45rem 0.9rem; border-radius: 8px; font-size: 0.875rem; font-weight: 500; }
        .btn-outline:hover { background: #f1f5f9; }
        main { max-width: 1200px; margin: 2rem auto; padding: 0 2rem; }
        .intro { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; }
        .intro h1 { font-size: 1.75rem; font-weight: 700; }
        .intro p { color: var(--muted); font-size: 0.95rem; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem; font-weight: 500; }
        .workspace { display: grid; grid-template-columns: 360px 1fr; gap: 1.5rem; align-items: start; }
        @media (max-width: 860px) { .workspace { grid-template-columns: 1fr; } }
        .form-panel, .table-panel { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
        .form-panel h2, .table-heading h2 { font-size: 1.15rem; font-weight: 600; margin-bottom: 1rem; }
        .field { margin-bottom: 1rem; }
        .field label { display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.35rem; }
        .field input, .field select { width: 100%; padding: 0.6rem 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem; }
        .field input:focus, .field select:focus { outline: none; border-color: var(--primary); }
        .primary { width: 100%; background: var(--primary); color: #fff; border: none; padding: 0.65rem 1rem; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 0.9rem; }
        .primary:hover { background: var(--primary-hover); }
        .table-heading { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .table-heading h2 { margin-bottom: 0; }
        .count { background: #dcfce7; color: var(--primary); font-size: 0.8rem; font-weight: 600; padding: 0.25rem 0.7rem; border-radius: 999px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
        th { border-bottom: 1px solid var(--border); padding: 0.75rem; color: var(--muted); font-weight: 600; }
        td { border-bottom: 1px solid var(--border); padding: 0.75rem; }
        .actions { display: flex; gap: 0.5rem; }
        .edit-button, .delete-button { padding: 0.35rem 0.7rem; border-radius: 6px; font-size: 0.8rem; font-weight: 500; cursor: pointer; text-decoration: none; border: none; }
        .edit-button { background: #fef3c7; color: var(--warning); }
        .delete-button { background: #fee2e2; color: var(--danger); }
        .empty { text-align: center; color: var(--muted); padding: 2rem 1rem; font-size: 0.9rem; }
        .error-text { color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <p class="brand">Katalog Farmasi</p>
            <div class="nav-links">
                <a href="{{ url('/dashboard') }}" class="btn-outline">&larr; Dashboard</a>
                <a href="{{ route('obat.create') }}" class="btn-outline">+ Halaman Tambah</a>
            </div>
        </div>
    </header>

    <main>
        <section class="intro">
            <div>
                <h1>Data Obat</h1>
                <p>Kelola daftar obat, jenis, dosis, dan harga.</p>
            </div>
        </section>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="workspace">
            <section class="form-panel" aria-labelledby="form-title">
                <h2 id="form-title">Tambah Obat</h2>
                <form action="{{ route('obat.store') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label for="nama_obat">Nama obat</label>
                        <input type="text" id="nama_obat" name="nama_obat" value="{{ old('nama_obat') }}" required maxlength="100" placeholder="Contoh: Paracetamol">
                        @error('nama_obat') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="jenis_obat">Jenis obat</label>
                        <select id="jenis_obat" name="jenis_obat" required>
                            <option value="">Pilih jenis obat</option>
                            <option value="Tablet" {{ old('jenis_obat') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="Sirup" {{ old('jenis_obat') == 'Sirup' ? 'selected' : '' }}>Sirup</option>
                            <option value="Kapsul" {{ old('jenis_obat') == 'Kapsul' ? 'selected' : '' }}>Kapsul</option>
                        </select>
                        @error('jenis_obat') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="dosis">Dosis</label>
                        <input type="text" id="dosis" name="dosis" value="{{ old('dosis') }}" required maxlength="100" placeholder="Contoh: 3 kali sehari">
                        @error('dosis') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" id="harga" name="harga" value="{{ old('harga') }}" required min="0" step="1" placeholder="Contoh: 15000">
                        @error('harga') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <button class="primary" type="submit">Simpan obat</button>
                </form>
            </section>

            <section class="table-panel" aria-labelledby="list-title">
                <div class="table-heading">
                    <h2 id="list-title">Daftar obat</h2>
                    <span class="count">{{ $obats->count() }} obat</span>
                </div>
                <div class="table-wrap">
                    @if($obats->isEmpty())
                        <p class="empty">Belum ada data obat. Tambahkan obat melalui formulir.</p>
                    @else
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama obat</th>
                                    <th>Jenis</th>
                                    <th>Dosis</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($obats as $obat)
                                    <tr>
                                        <td>{{ $obat->nama_obat }}</td>
                                        <td>{{ $obat->jenis_obat }}</td>
                                        <td>{{ $obat->dosis }}</td>
                                        <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                                        <td>
                                            <div class="actions">
                                                <a href="{{ route('obat.edit', $obat->id) }}" class="edit-button">Ubah</a>
                                                <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" onsubmit="return confirm('Hapus obat {{ $obat->nama_obat }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="delete-button">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </section>
        </div>
    </main>
</body>
</html>