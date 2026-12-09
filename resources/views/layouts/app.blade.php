<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DIPETGUNG - Sistem Pakar Diagnosis Penyakit Tanaman Jagung')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dipetgung.css') }}">
</head>
<body>
    <header class="dp-navbar">
        <div class="dp-container dp-navbar-inner">
            <a href="{{ route('home') }}" class="dp-brand">DIPETGUNG.</a>
            <nav class="dp-nav-links" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="dp-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('diagnosa.index') }}" class="dp-nav-link {{ request()->routeIs('diagnosa.*') ? 'is-active' : '' }}">Diagnosa</a>
                <a href="{{ route('riwayat.index') }}" class="dp-nav-link {{ request()->routeIs('riwayat.*') ? 'is-active' : '' }}">Riwayat</a>
            </nav>
        </div>
    </header>

    <main class="dp-main">
        @yield('content')
    </main>

    <footer class="dp-footer">
        <div class="dp-container">
            &copy; Copyright Dipetgung. All Rights Reserved
        </div>
    </footer>

    <button
        type="button"
        class="dp-scroll-top"
        aria-label="Kembali ke atas"
        onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
    >
        &uarr;
    </button>

    @stack('scripts')
</body>
</html>
