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
        {{-- Sama dengan pembuka halaman Tentang Kami --}}
        @include('pawon.partials.about-intro', ['angka' => $angka, 'judul' => 'h2', 'tautan' => true])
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
        {{-- kolase foto seperti di desain Figma: dua tempat duduk yang bisa dipesan --}}
        <div class="collage">
            <img src="{{ Vite::asset('resources/images/pawon/pendopo.jpeg') }}" alt="Meja dan bangku di pendopo joglo berdinding ukiran kayu" loading="lazy">
            <img src="{{ Vite::asset('resources/images/pawon/meja-saung.jpeg') }}" alt="Deretan meja dan bangku kayu di saung beratap anyaman bambu" loading="lazy">
        </div>
    </section>
@endsection
