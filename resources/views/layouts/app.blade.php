<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - @yield('title','')</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('login') }}">PMB</a>
            <div class="nav-right">
                @auth
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profil</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                    <a href="{{ route('register') }}" class="btn">Register</a>
                @endguest
            </div>
        </div>
    </nav>

    <main class="container py">
        @include('components.alert')
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>© {{ date('Y') }} PMB Mahasiswa — dibuat dengan ♥</p>
        </div>
    </footer>

    <script src="{{ asset('assets/js/app.js') }}" defer></script>
</body>
</html>
