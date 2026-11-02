<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#B91C32">
    <title>{{ $title ?? 'AnemiaCare: Kenali Anemia, Cegah Sejak Dini' }}</title>
    <meta name="description" content="{{ $description ?? 'Edukasi anemia yang mudah dipahami dan berbasis sumber tepercaya.' }}">
    <meta property="og:title" content="{{ $title ?? 'AnemiaCare' }}">
    <meta property="og:description" content="{{ $description ?? 'Edukasi anemia untuk remaja dan masyarakat.' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink antialiased">
    <a href="#konten" class="skip-link">Lewati ke konten utama</a>
    <div class="reading-progress" aria-hidden="true"><span data-reading-progress></span></div>
    <header class="site-header" data-header>
        <div class="container nav-wrap">
            <a href="{{ route('home') }}" class="brand" aria-label="AnemiaCare, kembali ke beranda">
                <span class="brand-mark" aria-hidden="true"><span></span></span>
                <span>Anemia<span>Care</span></span>
            </a>
            <nav class="desktop-nav" aria-label="Navigasi utama">
                <a @class(['active' => request()->routeIs('home')]) href="{{ route('home') }}">Beranda</a>
                <a @class(['active' => request()->routeIs('mengenal')]) href="{{ route('mengenal') }}">Mengenal</a>
                <a @class(['active' => request()->routeIs('penyebab')]) href="{{ route('penyebab') }}">Penyebab</a>
                <a @class(['active' => request()->routeIs('gejala')]) href="{{ route('gejala') }}">Gejala</a>
                <a @class(['active' => request()->routeIs('pencegahan')]) href="{{ route('pencegahan') }}">Pencegahan</a>
                <a @class(['active' => request()->routeIs('pemeriksaan')]) href="{{ route('pemeriksaan') }}">Pemeriksaan</a>
                <a @class(['active' => request()->routeIs('referensi')]) href="{{ route('referensi') }}">Referensi</a>
            </nav>
            <button class="menu-button" type="button" data-menu-button aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                <span></span><span></span><span></span>
            </button>
        </div>
        <nav id="mobile-menu" class="mobile-nav" data-mobile-menu aria-label="Navigasi seluler" hidden>
            @foreach ([['home','Beranda'],['mengenal','Mengenal Anemia'],['penyebab','Penyebab & Faktor Risiko'],['gejala','Gejala & Dampak'],['pencegahan','Pencegahan'],['pemeriksaan','Pemeriksaan & Penanganan'],['referensi','Referensi']] as [$route, $label])
                <a @class(['active' => request()->routeIs($route)]) href="{{ route($route) }}">{{ $label }} <span>→</span></a>
            @endforeach
        </nav>
    </header>

    <main id="konten">{{ $slot }}</main>

    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <a href="{{ route('home') }}" class="brand brand-light"><span class="brand-mark"><span></span></span><span>Anemia<span>Care</span></span></a>
                <p>Ruang belajar anemia yang jernih, ramah, dan berbasis sumber tepercaya.</p>
            </div>
            <div><p class="footer-label">Jelajahi</p><a href="{{ route('mengenal') }}">Mulai belajar</a><a href="{{ route('pencegahan') }}">Langkah pencegahan</a><a href="{{ route('referensi') }}">Sumber ilmiah</a></div>
            <div><p class="footer-label">Kredit akademik</p><p>Rayya Syakira · 2413201029</p><p>Dr. Eka Budi Satria, SKM., MPH.</p></div>
        </div>
        <div class="container footer-bottom"><p>© {{ date('Y') }} AnemiaCare · Untuk tujuan edukasi.</p><p>Bukan pengganti konsultasi, pemeriksaan, atau perawatan tenaga kesehatan.</p></div>
    </footer>
</body>
</html>
