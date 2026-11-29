@extends('pawon.layouts.app')

@section('title', 'Beranda')
@section('page', 'index.html')
@section('script', 'home')
@section('body_class', 'home')

@section('content')
    {{-- hero memenuhi layar pertama: foto joglo sebagai latar, teks di kiri bawah --}}
    <section class="hero">
        <img src="{{ Vite::asset('resources/images/pawon/hero-joglo.jpg') }}" alt="Joglo Pawon Ratu Roso di antara pepohonan saat senja" fetchpriority="high">
        <div class="hero-text">
            <h1>Dapur Jawa yang selalu <em>menyambut</em> Anda</h1>
            <p>Masakan rumahan, sajian prasmanan dan suasana yang membuat Anda betah berlama-lama. Datang bersama keluarga dan rasakan suasana desa yang tenang.</p>
            {{-- Booking adalah tujuan utama situs, jadi tombol utama; Lihat Menu tombol kedua --}}
            <div class="acts">
                <a class="btn btn-lg" href="{{ route('booking') }}">Booking Meja</a>
                <a class="btn btn-lg ghost" href="{{ route('menu') }}">Lihat Menu</a>
            </div>
        </div>
    </section>

    <section class="band paper">
        <div class="about">
            <div class="about-photo">
                <img src="{{ Vite::asset('resources/images/pawon/about.jpg') }}" alt="Sajian prasmanan" loading="lazy">
            </div>
            <div class="about-text">
                <h2>Tentang Kami</h2>
                <p class="lead">Pawon berarti dapur dalam bahasa Jawa, dan di sinilah rasa Jawa yang hangat kami jaga. Pawon Ratu Roso menyajikan sayur, lauk, dan jajanan rumahan dengan bumbu yang mengingatkan Anda pada masakan nenek. Rasakan kenikmatan sederhana yang membuat rindu untuk kembali.</p>
                <div class="stats">
                    <div><b>4.7</b>Penilaian Pelanggan</div>
                    <div><b>40+</b>Menu</div>
                </div>
            </div>
        </div>
    </section>

    <section class="wrap wide band">
        <div class="sh">
            <h2>Menu Favorit</h2>
            <a class="ulink" href="{{ route('menu') }}">Lihat semua menu</a>
        </div>
        {{-- 4 favorit: selalu 4 kolom (2 di layar kecil) supaya tidak ada kartu yang tersisa sendiri --}}
        <div class="grid four" id="favGrid"></div>
        <div class="sh spaced">
            <h2>Menu Baru</h2>
        </div>
        <div class="grid" id="newGrid"></div>
    </section>

    <section class="bookband">
        <div>
            <h2 class="big">Booking Meja Anda</h2>
            <p>Pesan tempat hanya dalam hitungan detik. Setelah itu, tinggal datang, duduk, dan nikmati.</p>
            <a class="btn btn-lg" href="{{ route('booking') }}">Booking Meja</a>
        </div>
        {{-- kolase foto seperti di desain Figma; tambah foto di sini bila sudah ada --}}
        <div class="collage">
            <img src="{{ Vite::asset('resources/images/pawon/gallery.jpg') }}" alt="Taman dan gazebo" loading="lazy">
            <img src="{{ Vite::asset('resources/images/pawon/hero.jpg') }}" alt="Bagian depan Pawon Ratu Roso" loading="lazy">
        </div>
    </section>
@endsection
