@extends('pawon.layouts.app')

@section('title', 'Menu')
@section('page', 'menu.html')
@section('script', 'menu')

@section('content')
    <section class="wrap wide">
        <h1 class="sr-only">Menu Pawon Ratu Roso</h1>
        <div class="menutools">
            <input id="q" type="search" placeholder="Cari menu, mis. ayam, kopi, pepes" aria-label="Cari menu">
            <span id="count"></span>
            {{-- dua tampilan: kartu berfoto (desain Figma) atau daftar ringkas seperti menu cetak --}}
            <div class="viewtoggle" role="group" aria-label="Tampilan menu">
                <button type="button" data-view="card" aria-pressed="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/></svg>Kartu
                </button>
                <button type="button" data-view="list" aria-pressed="false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>Daftar
                </button>
            </div>
        </div>
        <div id="menuRoot"></div>
    </section>
@endsection
