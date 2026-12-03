@extends('pawon.layouts.app')

@section('title', 'Lupa Kata Sandi')
@section('page', 'masuk.html')
@section('script', 'login')
@section('body_class', 'authpage')

@section('content')
    <figure class="authphoto">
        <img src="{{ Vite::asset('resources/images/pawon/lorong-bambu.jpeg') }}" alt="Lorong beratap anyaman bambu menuju taman Pawon Ratu Roso">
    </figure>
    <section class="authbox">
        <h1>Lupa Kata Sandi</h1>
        <p>Masukkan email akun Anda. Kami kirimkan tautan untuk membuat kata sandi baru.</p>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <label>Email
                <input name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            </label>
            @if (session('status'))
                <p class="ok" role="status">{{ session('status') }}</p>
            @endif
            @if (session('tautan_lokal'))
                {{-- hanya muncul saat email dicatat ke log (MAIL_MAILER=log), lihat AuthController::sendResetLink --}}
                <p class="small">Mode lokal: email tidak benar-benar terkirim. <a href="{{ session('tautan_lokal') }}">Buka tautan atur ulang kata sandi</a>.</p>
            @endif
            @if ($errors->any())
                <p class="err" role="alert">{{ $errors->first() }}</p>
            @endif
            <button class="btn" type="submit">Kirim Tautan</button>
        </form>
        <p class="alt">Ingat kata sandi Anda? <a href="{{ route('login') }}">Masuk</a></p>
    </section>
@endsection
