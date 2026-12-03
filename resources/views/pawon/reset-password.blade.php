@extends('pawon.layouts.app')

@section('title', 'Atur Ulang Kata Sandi')
@section('page', 'masuk.html')
@section('script', 'login')
@section('body_class', 'authpage')

@section('content')
    <figure class="authphoto">
        <img src="{{ Vite::asset('resources/images/pawon/lorong-bambu.jpeg') }}" alt="Lorong beratap anyaman bambu menuju taman Pawon Ratu Roso">
    </figure>
    <section class="authbox">
        <h1>Kata Sandi Baru</h1>
        <p>Buat kata sandi baru untuk akun Anda, minimal 8 karakter.</p>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <label>Email
                <input name="email" type="email" value="{{ old('email', request('email')) }}" required autocomplete="email">
            </label>
            <label>Kata sandi baru
                <input name="password" type="password" required minlength="8" autocomplete="new-password">
            </label>
            <label>Ulangi kata sandi baru
                <input name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
            </label>
            @if ($errors->any())
                <p class="err" role="alert">{{ $errors->first() }}</p>
            @endif
            <button class="btn" type="submit">Simpan Kata Sandi</button>
        </form>
        <p class="alt"><a href="{{ route('password.request') }}">Minta tautan baru</a></p>
    </section>
@endsection
