@extends('pawon.layouts.app')

@section('title', 'Profil')
@section('page', 'profil.html')
@section('script', 'profile')

@section('content')
    <section class="wrap prof" id="profRoot">
        <aside class="card">
            <div class="avatar" id="av">{{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}</div>
            <h2 id="pn">{{ auth()->user()->nama }}</h2>
            <p id="pe" class="small">{{ auth()->user()->email }}</p>
            <div class="mini">
                <div><b id="c1">0</b>Sedang diproses</div>
                <div><b id="c2">0</b>Total Pesanan</div>
            </div>
            <a class="btn" href="{{ route('booking') }}">Buat Booking Baru</a>
            <form method="post" action="{{ route('logout') }}" style="display:contents">
                @csrf
                <button class="btn ghost" id="logout" type="submit">Keluar</button>
            </form>
        </aside>
        <div class="card">
            <h1>Pesanan Saya</h1>
            <p class="small">Status pesanan diperbarui setelah admin memberi keputusan lewat WhatsApp</p>
            <div class="tabs">
                <button class="on" data-t="p">Sedang diproses</button>
                <button data-t="h">Riwayat</button>
            </div>
            <div id="orders"></div>
            <script type="application/json" id="pawon-orders">@json($orders, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE)</script>
        </div>
    </section>
@endsection
