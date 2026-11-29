@extends('pawon.layouts.app')

@section('title', 'Booking')
@section('page', 'booking.html')
@section('script', 'booking')

@section('content')
    <section class="wrap">
        @guest
            <div class="gate card">
                <div class="lock" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/><path d="M12 14.5v2.5"/></svg>
                </div>
                <h1>Akun Diperlukan Untuk Booking</h1>
                <p>Daftar hanya butuh waktu singkat, dan Anda bisa langsung memesan meja setelahnya.</p>
                <a class="btn" href="{{ route('register') }}">Daftar Sekarang</a>
                <a class="btn ghost" href="{{ route('login') }}">Sudah punya akun? Masuk</a>
                <a class="ulink" href="{{ route('terms') }}">Baca Syarat &amp; Ketentuan booking</a>
            </div>
        @else
            <h1 class="sr-only">Booking Meja</h1>
            {{-- data-dp-min: DP minimal, dipakai booking.js untuk menampilkan pilihan DP/lunas sebelum dikirim --}}
            <div id="wiz" class="wiz card" data-dp-min="{{ \App\Models\Booking::DP_MINIMAL }}">
                <template id="ketentuan">@include('pawon.partials.ketentuan')</template>
                <ol class="steps" id="steps"></ol>
                <div id="pane"></div>
                <div class="wizbar">
                    <button class="btn ghost" id="back">Kembali</button>
                    <span id="sum"></span>
                    <button class="btn" id="next">Lanjut</button>
                </div>
            </div>
        @endguest
    </section>
@endsection
