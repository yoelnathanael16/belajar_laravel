@extends('pawon.layouts.app')

@section('title', 'Tentang Kami')
@section('page', 'tentang-kami.html')
@section('script', 'about')

@section('content')
    {{-- Pembuka: cerita singkat dan angka langsung dari database --}}
    <section class="wrap band">
        <div class="about about-intro">
            <div class="about-text">
                <p class="eyebrow">Tentang Kami</p>
                <h1>Setiap rasa ada ceritanya</h1>
                <p class="intro">Pawon berarti dapur dalam bahasa Jawa, dan di sinilah rasa Jawa yang hangat kami jaga. Pawon Ratu Roso menyajikan sayur, lauk, dan jajanan rumahan dengan bumbu yang mengingatkan Anda pada masakan nenek, di tengah taman yang lapang untuk acara bersama keluarga, kantor, atau teman lama.</p>
                @include('pawon.partials.stats', ['angka' => $angka, 'denganTamu' => true])
            </div>
            <div class="about-photo">
                <img src="{{ Vite::asset('resources/images/pawon/about.jpg') }}" alt="Sajian prasmanan">
            </div>
        </div>
    </section>

    {{-- Fasilitas: satu foto besar di kiri, dua foto bertumpuk di kanan --}}
    <section class="band paper facilities">
        <div class="facilities-head">
            <p class="eyebrow">Fasilitas</p>
            <h2>Ruang lapang untuk acara bersama</h2>
            <p class="intro">Dari makan bersama sampai foto rombongan, semua ada di satu tempat.</p>
        </div>
        <div class="mosaic">
            <figure class="mosaic-tile is-big">
                <img src="{{ Vite::asset('resources/images/pawon/seating.jpeg') }}" alt="Area makan beratap anyaman bambu dengan meja kayu panjang" loading="lazy">
                <figcaption>
                    <h3>Area Makan Luas</h3>
                    <p>Saung bambu dan meja kayu panjang, teduh untuk satu rombongan.</p>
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
                <p class="eyebrow">Kata Pelanggan</p>
                <h2>Mereka sudah merasakannya</h2>
            </header>
            @foreach ($ulasan as $u)
                <blockquote class="review-card">
                    <div class="review-stars" role="img" aria-label="{{ $u['rating'] }} dari 5 bintang">{{ str_repeat('★', $u['rating']) . str_repeat('☆', 5 - $u['rating']) }}</div>
                    <p>&ldquo;{{ $u['komentar'] }}&rdquo;</p>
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
