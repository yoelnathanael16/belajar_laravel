@extends('pawon.layouts.app')

@section('title', 'Syarat & Ketentuan')
@section('page', 'syarat-ketentuan.html')
@section('script', 'about')

@section('content')
    <section class="wrap band terms-page">
        <h1>Syarat &amp; Ketentuan Booking</h1>
        <p class="intro">Mohon dibaca sebelum memesan meja. Ketentuan ini berlaku untuk semua booking di Pawon Ratu Roso.</p>
        @include('pawon.partials.ketentuan')
        <p class="small">Ada pertanyaan? <a href="{{ route('contact') }}">Hubungi kami</a> atau chat admin lewat WhatsApp.</p>
        <a class="btn" href="{{ route('booking') }}">Booking Meja</a>
    </section>
@endsection
