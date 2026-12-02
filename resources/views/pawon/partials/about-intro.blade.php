{{--
    Cerita singkat Pawon Ratu Roso + angka dari database. Dipakai di halaman Tentang Kami (judul h1)
    dan di Beranda (judul h2 + tautan ke halaman Tentang Kami), supaya keduanya selalu sama.
    Variabel: $angka (AboutStats::angka()), $judul ('h1' atau 'h2'), $tautan (bool, default false).
--}}
@php($judul ??= 'h1')
<div class="about about-intro">
    <div class="about-text">
        <{{ $judul }}>Setiap rasa ada ceritanya</{{ $judul }}>
        <p class="subjudul">Rumah makan Jawa dengan masakan rumahan dan taman luas untuk acara keluarga, kantor, atau teman lama.</p>
        <p class="intro">Pawon berarti dapur dalam bahasa Jawa, dan di sinilah rasa Jawa yang hangat kami jaga. Kami menyajikan sayur, lauk, dan jajanan rumahan dengan bumbu yang mengingatkan Anda pada masakan nenek.</p>
        @include('pawon.partials.stats', ['angka' => $angka, 'denganTamu' => true])
        @if ($tautan ?? false)
            <a class="ulink about-more" href="{{ route('about') }}">Selengkapnya tentang kami</a>
        @endif
    </div>
    <div class="about-photo">
        {{-- Di Beranda bagian ini ada di bawah hero, jadi fotonya boleh dimuat belakangan --}}
        <img src="{{ Vite::asset('resources/images/pawon/taman-joglo.jpeg') }}" alt="Joglo di tengah taman tropis dengan jalan setapak berpagar bambu" @if ($judul !== 'h1') loading="lazy" @endif>
    </div>
</div>
