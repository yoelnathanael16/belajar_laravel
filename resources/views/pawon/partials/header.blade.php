<header class="nav">
    <a class="brand" href="{{ route('home') }}">
        <img src="{{ Vite::asset('resources/images/pawon/logo.png') }}" alt="Logo Pawon Ratu Roso">
        <span>Pawon Ratu Roso</span>
    </a>
    <button class="burger" aria-label="Buka menu" aria-expanded="false">&#9776;</button>
    <nav id="mainnav">
        <a href="{{ route('home') }}" @class(['on' => request()->routeIs('home')])>Beranda</a>
        <a href="{{ route('about') }}" @class(['on' => request()->routeIs('about')])>Tentang Kami</a>
        <a href="{{ route('menu') }}" @class(['on' => request()->routeIs('menu')])>Menu</a>
        <a href="{{ route('contact') }}" @class(['on' => request()->routeIs('contact')])>Hubungi Kami</a>
        <span id="authSlot">
            @auth
                {{-- huruf awal nama akun, sama dengan avatar di halaman Profil --}}
                <a href="{{ route('profile') }}" @class(['prof-l', 'on' => request()->routeIs('profile')])><i aria-hidden="true">{{ Str::upper(Str::substr(auth()->user()->nama, 0, 1)) }}</i><span>Profil</span></a>
            @elseif (request()->routeIs('login'))
                <a class="on" href="{{ route('login') }}">Masuk</a>
            @else
                <a @class(['on' => request()->routeIs('register')]) href="{{ route('register') }}">Daftar</a>
            @endauth
        </span>
        {{-- tombol reservasi selalu terlihat, seperti situs restoran pada umumnya --}}
        <a @class(['btn-nav', 'on' => request()->routeIs('booking')]) href="{{ route('booking') }}">Booking Meja</a>
    </nav>
</header>
