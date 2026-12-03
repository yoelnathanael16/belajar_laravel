@extends('pawon.layouts.app')

@section('title', 'Profil')
@section('page', 'profil.html')
@section('script', 'profile')

@section('content')
    @php($user = auth()->user())
    <section class="wrap prof">
        <aside class="card">
            <div class="avatar">{{ Str::upper(Str::substr($user->nama, 0, 1)) }}</div>
            <div>
                <h2>{{ $user->nama }}</h2>
                <p class="small">{{ $user->email }}</p>
            </div>
            <dl class="pinfo">
                <dt>Nomor WhatsApp</dt><dd>{{ $user->no_whatsapp }}</dd>
                <dt>Bergabung sejak</dt><dd>{{ $user->created_at->locale('id')->translatedFormat('F Y') }}</dd>
            </dl>
            <div class="mini">
                <div><b id="c1">0</b>Sedang diproses</div>
                <div><b id="c2">0</b>Total Pesanan</div>
            </div>
            <a class="btn" href="{{ route('booking') }}">Buat Booking Baru</a>
            <button class="btn ghost" type="button" onclick="document.getElementById('ubahProfil').showModal()">Ubah Profil</button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn ghost" type="submit">Keluar</button>
            </form>
        </aside>

        {{-- dibuka otomatis bila isian profil ditolak validasi, supaya pesan errornya terlihat --}}
        @php($salahProfil = $errors->hasAny(['nama', 'email', 'no_whatsapp']))
        <dialog id="ubahProfil" class="mdetail rdlg" aria-labelledby="upTitle" @if ($salahProfil) data-open @endif>
            <form method="POST" action="{{ route('profile.update') }}" class="md-body">
                @csrf @method('PUT')
                <h2 id="upTitle">Ubah Profil</h2>
                <p class="small">Nomor WhatsApp dipakai admin untuk mengonfirmasi pesanan Anda.</p>
                <label>Nama lengkap
                    <input name="nama" value="{{ old('nama', $user->nama) }}" required autocomplete="name">
                </label>
                <label>Email
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                </label>
                <label>Nomor WhatsApp
                    <input name="no_whatsapp" type="tel" value="{{ old('no_whatsapp', $user->no_whatsapp) }}" required autocomplete="tel" placeholder="081234567890">
                </label>
                @if ($salahProfil)
                    <p class="err" role="alert">{{ $errors->first() }}</p>
                @endif
                <div class="rv-acts">
                    <button type="button" class="btn ghost" onclick="this.closest('dialog').close()">Batal</button>
                    <button class="btn" type="submit">Simpan</button>
                </div>
            </form>
        </dialog>
        <script>{{-- dialog modal hanya bisa dibuka lewat JavaScript --}}
            document.querySelector('#ubahProfil[data-open]')?.showModal();
        </script>
        <div class="card">
            <h1>Pesanan Saya</h1>
            <p class="small">Status pesanan diperbarui setelah admin memberi keputusan lewat WhatsApp</p>
            @if (session('status'))
                <p class="ok" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->any() && ! $salahProfil)
                <p class="err" role="alert">{{ $errors->first() }}</p>
            @endif
            <div class="tabs">
                <button class="on" data-t="p">Sedang diproses <span class="n" id="n1">0</span></button>
                <button data-t="h">Riwayat <span class="n" id="n2">0</span></button>
            </div>
            <div id="orders"></div>
        </div>
    </section>
    <script type="application/json" id="pawon-orders">@json($orders, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE)</script>
@endsection
