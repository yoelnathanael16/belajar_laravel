<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthController extends Controller
{
    private const MESSAGES = [
        'required' => ':attribute wajib diisi.',
        'email' => 'Format email belum benar.',
        'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
        'no_whatsapp.regex' => 'Nomor WhatsApp belum benar, contoh: 081234567890.',
        'password.min' => 'Kata sandi minimal :min karakter.',
    ];

    private const ATTRIBUTES = [
        'nama' => 'Nama lengkap',
        'email' => 'Email',
        'no_whatsapp' => 'Nomor WhatsApp',
        'password' => 'Kata sandi',
    ];

    public function login(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], self::MESSAGES, self::ATTRIBUTES);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($request->user()->homeUrl());
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_whatsapp' => ['required', 'regex:/^(\+62|62|0)8\d{7,12}$/'],
            'password' => ['required', PasswordRule::min(8)],
        ], self::MESSAGES, self::ATTRIBUTES);

        // role tidak diisi di sini, jadi selalu "customer" (nilai default di database)
        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('profile'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /** Pelanggan mengubah nama, email, dan nomor WhatsApp dari halaman Profil. */
    public function updateProfile(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        $user = $request->user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_whatsapp' => ['required', 'regex:/^(\+62|62|0)8\d{7,12}$/'],
        ], ['email.unique' => 'Email ini sudah dipakai akun lain.'] + self::MESSAGES, self::ATTRIBUTES);

        $user->update($data);

        return redirect()->route('profile')->with('status', 'Profil diperbarui.');
    }

    /**
     * Kirim tautan atur ulang kata sandi ke email.
     * Pesan yang sama untuk email terdaftar maupun tidak, supaya daftar akun tidak bisa ditebak.
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        $request->validate(['email' => ['required', 'email']], self::MESSAGES, self::ATTRIBUTES);

        $tautan = null;
        $status = Password::sendResetLink($request->only('email'), function (User $user, string $token) use (&$tautan) {
            $user->sendPasswordResetNotification($token);
            // shortcut: dengan MAIL_MAILER=log email hanya masuk storage/logs/laravel.log, jadi tautannya
            // ditampilkan di layar untuk demo lokal; hapus begitu email sungguhan (SMTP) dipakai
            if (config('mail.default') === 'log') {
                $tautan = route('password.reset', ['token' => $token, 'email' => $user->email]);
            }
        });

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors(['email' => 'Tunggu sebentar sebelum meminta tautan lagi.'])->onlyInput('email');
        }

        return back()->with('status', 'Jika email tersebut terdaftar, tautan untuk mengatur ulang kata sandi sudah dikirim.')
            ->with('tautan_lokal', $tautan);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], ['password.confirmed' => 'Konfirmasi kata sandi tidak sama.'] + self::MESSAGES, self::ATTRIBUTES);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            // kolom password di-hash otomatis (cast "hashed" di model User)
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Kata sandi sudah diganti. Silakan masuk dengan kata sandi baru.')
            : back()->withErrors(['email' => 'Tautan sudah tidak berlaku atau email tidak cocok. Minta tautan baru.'])->onlyInput('email');
    }
}
