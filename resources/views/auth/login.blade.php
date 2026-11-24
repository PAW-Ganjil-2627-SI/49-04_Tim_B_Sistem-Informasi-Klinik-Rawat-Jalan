<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Klinik Rawat Jalan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="auth-page">
        <div class="auth-shell">
            <a href="{{ route('login') }}" class="auth-brand">Klinik Rawat Jalan</a>

            <div class="auth-card">
                <p class="auth-eyebrow">Sistem Informasi Klinik</p>
                <h1>Login</h1>
                <p class="auth-description">Masuk dengan akun yang sudah terdaftar.</p>

                @if (session('success'))
                    <p class="auth-message is-success">{{ session('success') }}</p>
                @endif

                @if ($errors->any())
                    <p class="auth-message">{{ $errors->first() }}</p>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
                    @csrf
                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}">
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password">
                    </div>
                    <button type="submit" class="primary auth-submit">Masuk</button>
                </form>

                <details class="register-details" open>
                    <summary>Belum punya akun? Buat akun</summary>

                    <form method="POST" action="{{ route('register.submit') }}" class="auth-form register-form">
                        @csrf
                        <div class="field">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}">
                        </div>
                        <div class="field">
                            <label for="reg_email">Email</label>
                            <input type="email" id="reg_email" name="email" value="{{ old('email') }}">
                        </div>
                        <div class="field">
                            <label for="role">Role</label>
                            <select id="role" name="role">
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="petugas" {{ old('role') === 'petugas' ? 'selected' : '' }}>Petugas</option>
                                <option value="dokter" {{ old('role') === 'dokter' ? 'selected' : '' }}>Dokter</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="reg_password">Password</label>
                            <input type="password" id="reg_password" name="password">
                        </div>
                        <div class="field">
                            <label for="password_confirmation">Konfirmasi password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation">
                        </div>
                        <button type="submit" class="secondary auth-submit">Buat akun</button>
                    </form>
                </details>
            </div>

            <p class="auth-footer">Klinik Rawat Jalan</p>
        </div>
    </div>
</body>
</html>