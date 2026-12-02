@extends('pawon.layouts.app')

@section('title', 'Tentang Kami')
@section('page', 'tentang-kami.html')
@section('script', 'about')

@section('content')
    {{-- Pembuka: cerita singkat dan angka langsung dari database --}}
    <section class="wrap band">
        @include('pawon.partials.about-intro', ['angka' => $angka, 'judul' => 'h1'])
    </section>

    {{-- Fasilitas: dua foto tinggi di kiri (saung, taman), dua foto bertumpuk di kanan --}}
    <section class="band paper facilities">
        <div class="facilities-head">
            <h2>Ruang lapang untuk acara bersama</h2>
            <p class="subjudul">Saung makan, area taman, spot foto, dan playground anak ada di satu tempat, cukup luas untuk acara rombongan.</p>
        </div>
        <div class="mosaic">
            <figure class="mosaic-tile is-big">
                <img src="{{ Vite::asset('resources/images/pawon/seating.jpeg') }}" alt="Area makan beratap anyaman bambu dengan meja kayu panjang" loading="lazy">
                <figcaption>
                    <h3>Area Makan Luas</h3>
                    <p>Saung bambu dan meja kayu panjang, teduh untuk satu rombongan.</p>
                </figcaption>
            </figure>
            <figure class="mosaic-tile is-big">
                <img src="{{ Vite::asset('resources/images/pawon/taman.jpeg') }}" alt="Meja dan bangku kayu di taman berkerikil yang teduh" loading="lazy">
                <figcaption>
                    <h3>Area Taman</h3>
                    <p>Makan santai di bawah pepohonan.</p>
                </figcaption>
            </figure>
            <figure class="mosaic-tile">
                <img src="{{ Vite::asset('resources/images/pawon/photo-area.jpeg') }}" alt="Spot foto Jendela Roso berdinding bata merah di taman" loading="lazy">
                <figcaption>
                    <h3>Spot Foto Jendela Roso</h3>
                    <p>Foto bersama di tengah taman hijau.</p>
                </figcaption>
            </figure>
            <figure class="mosaic-tile">
                <img src="{{ Vite::asset('resources/images/pawon/playground.jpeg') }}" alt="Playground anak dengan perosotan dan matras warna-warni" loading="lazy">
                <figcaption>
                    <h3>Playground Anak</h3>
                    <p>Anak bermain, orang tua tetap santai.</p>
                </figcaption>
            </figure>
        </div>
        <ul class="facility-notes">
            <li>Parkir motor dan mobil yang luas</li>
            <li>Buka setiap hari 08.00 - 17.00 WIB</li>
        </ul>
    </section>

    {{-- Kata pelanggan: disembunyikan bila belum ada ulasan yang layak ditampilkan --}}
    @if (count($ulasan))
        <section class="wrap band testimonials">
            <header>
                <h2>Mereka sudah merasakannya</h2>
                <p class="subjudul">Ulasan dari pelanggan yang sudah mengadakan acara di Pawon Ratu Roso.</p>
            </header>
            @foreach ($ulasan as $u)
                <blockquote class="review-card">
                    <div class="review-stars" role="img" aria-label="{{ $u['rating'] }} dari 5 bintang">{{ str_repeat('★', $u['rating']) . str_repeat('☆', 5 - $u['rating']) }}</div>
                    <p>{{ $u['komentar'] }}</p>
                    <cite>{{ $u['nama'] }} · {{ $u['menu'] }}</cite>
                </blockquote>
            @endforeach
        </section>
    @endif

    {{-- Ajakan booking di pita gelap --}}
    <section class="bookband about-cta">
        <div>
            <h2>Rencanakan acara Anda di sini</h2>
            <p>Pilih tanggal, jumlah tamu, dan menu. Kami konfirmasi secepatnya.</p>
        </div>
        <div class="acts">
            <a class="btn" href="{{ route('booking') }}">Booking Meja</a>
            <a class="btn ghost" href="https://wa.me/6281213865343" target="_blank" rel="noopener">Tanya via WhatsApp</a>
        </div>
    </section>
@endsection
