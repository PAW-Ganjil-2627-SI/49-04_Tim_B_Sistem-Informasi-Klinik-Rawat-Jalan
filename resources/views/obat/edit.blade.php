<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Obat | Farmasi</title>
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
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
        body { background: var(--bg); color: var(--text); line-height: 1.5; }
        header { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1rem 2rem; }
        .header-content { max-width: 600px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .brand { font-weight: 700; font-size: 1.15rem; color: var(--primary); }
        main { max-width: 600px; margin: 2rem auto; padding: 0 2rem; }
        .form-panel { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 1.75rem; }
        .form-panel h1 { font-size: 1.4rem; margin-bottom: 0.25rem; }
        .subtitle { color: var(--muted); font-size: 0.9rem; margin-bottom: 1.5rem; }
        .field { margin-bottom: 1rem; }
        .field label { display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.35rem; }
        .field input, .field select { width: 100%; padding: 0.6rem 0.75rem; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem; }
        .field input:focus, .field select:focus { outline: none; border-color: var(--primary); }
        .form-actions { display: flex; gap: 0.75rem; margin-top: 1.5rem; }
        .primary { flex: 1; background: var(--primary); color: #fff; border: none; padding: 0.65rem 1rem; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 0.9rem; }
        .primary:hover { background: var(--primary-hover); }
        .secondary { text-decoration: none; text-align: center; background: #f1f5f9; color: var(--text); padding: 0.65rem 1rem; border-radius: 8px; font-weight: 500; font-size: 0.9rem; }
        .error-text { color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <p class="brand">Katalog Farmasi</p>
        </div>
    </header>

    <main>
        <section class="form-panel">
            <h1>Ubah Obat</h1>
            <p class="subtitle">Sedang mengubah data <strong>{{ $obat->nama_obat }}</strong>.</p>

            <form action="{{ route('obat.update', $obat->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="nama_obat">Nama obat</label>
                    <input type="text" id="nama_obat" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required maxlength="100">
                    @error('nama_obat') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="jenis_obat">Jenis obat</label>
                    <select id="jenis_obat" name="jenis_obat" required>
                        <option value="">Pilih jenis obat</option>
                        <option value="Tablet" {{ old('jenis_obat', $obat->jenis_obat) == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                        <option value="Sirup" {{ old('jenis_obat', $obat->jenis_obat) == 'Sirup' ? 'selected' : '' }}>Sirup</option>
                        <option value="Kapsul" {{ old('jenis_obat', $obat->jenis_obat) == 'Kapsul' ? 'selected' : '' }}>Kapsul</option>
                    </select>
                    @error('jenis_obat') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="dosis">Dosis</label>
                    <input type="text" id="dosis" name="dosis" value="{{ old('dosis', $obat->dosis) }}" required maxlength="100">
                    @error('dosis') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga', $obat->harga) }}" required min="0" step="1">
                    @error('harga') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div class="form-actions">
                    <button class="primary" type="submit">Simpan perubahan</button>
                    <a href="{{ route('obat.index') }}" class="secondary">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>