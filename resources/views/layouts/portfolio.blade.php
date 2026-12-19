<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portofolio') · Ardra Wirya</title>

    {{-- Layout khusus halaman publik. Panel admin tetap memakai layouts.app (Bootstrap). --}}
    @vite(['resources/css/portfolio.css', 'resources/js/app.js'])
</head>

<body class="pf">
    <a href="#konten" class="pf-skip">Lewati ke konten</a>

    <header class="pf-header">
        <div class="pf-wrap pf-header__inner">
            <a href="{{ route('home') }}" class="pf-brand" aria-label="Beranda">
                <span class="pf-brand__mark">aw</span>
                <span class="pf-brand__name">ardra wirya</span>
            </a>

            <nav class="pf-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')])>Home</a>
                <a href="{{ route('about') }}" @class(['is-active' => request()->routeIs('about')])>About</a>
                <a href="{{ route('education') }}" @class(['is-active' => request()->routeIs('education')])>Education</a>
                <a href="{{ route('projects') }}" @class(['is-active' => request()->routeIs('projects*')])>Projects</a>
                <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact')])>Contact</a>
            </nav>

            <div class="pf-auth">
                @auth
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('post.dashboard.index') }}" class="pf-btn pf-btn--ghost">Dashboard</a>
                    @else
                        <a href="{{ route('profile.saya') }}" class="pf-btn pf-btn--ghost">{{ Auth::user()->name }}</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="pf-btn pf-btn--ghost">Logout</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="pf-btn pf-btn--ghost">Login</a>
                @endguest
            </div>
        </div>
    </header>

    <main id="konten">
        @yield('content')
    </main>

    <footer class="pf-footer">
        <div class="pf-wrap pf-footer__inner">
            <p class="pf-mono">&copy; {{ date('Y') }} Muhammad Ardra Wirya</p>
            <p class="pf-mono pf-muted">Teknologi Rekayasa Perangkat Lunak · Sekolah Vokasi UGM</p>
        </div>
    </footer>
</body>
</html>
