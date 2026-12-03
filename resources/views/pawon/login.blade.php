@extends('pawon.layouts.app')

@section('title', 'Masuk')
@section('page', 'masuk.html')
@section('script', 'login')
@section('body_class', 'authpage')

@section('content')
    <figure class="authphoto">
        <img src="{{ Vite::asset('resources/images/pawon/lorong-bambu.jpeg') }}" alt="Lorong beratap anyaman bambu menuju taman Pawon Ratu Roso">
    </figure>
    <section class="authbox">
        <h1>Selamat Datang Kembali</h1>
        <p>Senang bertemu Anda lagi. Masuk untuk melanjutkan.</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Email
                <input name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            </label>
            <label>Kata sandi
                <input name="password" type="password" required autocomplete="current-password">
            </label>
            <a class="forgot" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            @if (session('status'))
                <p class="ok" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <p class="err" role="alert">{{ $errors->first() }}</p>
            @endif
            <button class="btn" type="submit">Masuk</button>
        </form>
        <p class="alt">Belum punya akun? <a href="{{ route('register') }}">Gabung sekarang</a></p>
    </section>
@endsection
