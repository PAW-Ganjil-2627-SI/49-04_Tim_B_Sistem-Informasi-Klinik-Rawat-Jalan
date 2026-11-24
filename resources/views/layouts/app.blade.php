<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Rawat Jalan')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="brand-nav-group">
                <a href="{{ route('dashboard') }}" class="brand">Klinik Rawat Jalan</a>

                @auth
                    <nav class="main-nav">
                        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                            Dashboard
                        </a>
                    </nav>
                @endauth
            </div>

            @auth
                <div class="account-menu">
                    <span class="user-pill">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-button">Keluar</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
