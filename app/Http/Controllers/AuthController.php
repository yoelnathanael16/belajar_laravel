<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $credentials['email'] = strtolower(trim($credentials['email']));

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectAfterAuth($request);
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_whatsapp' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'password' => ['required', 'string', Password::min(6)],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Nomor WhatsApp belum benar (contoh: 081234567890).',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        // role sengaja tidak diambil dari input: pendaftar selalu customer.
        $user = User::create([
            'nama' => trim($data['nama']),
            'email' => $data['email'],
            'no_whatsapp' => $data['no_whatsapp'],
            'password' => $data['password'], // di-hash otomatis lewat cast 'hashed'
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectAfterAuth($request);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Kembali ke halaman yang diminta sebelum login (middleware auth atau ?next=),
     * selain itu ke profil. Hanya path di situs ini yang diterima.
     */
    private function redirectAfterAuth(Request $request): RedirectResponse
    {
        // ?next= yang eksplisit menang atas URL lama yang disimpan middleware auth.
        if ($next = $this->safeNext($request)) {
            $request->session()->forget('url.intended');

            return redirect($next);
        }

        return redirect()->intended(route('profile'));
    }

    /**
     * ?next= boleh berupa path ("/booking") atau URL lengkap ke host yang sama
     * (JS membangunnya dari route(), jadi bentuknya "http://host/booking").
     * Dikembalikan sebagai path saja; URL ke situs lain ditolak.
     */
    private function safeNext(Request $request): ?string
    {
        $next = (string) $request->input('next');

        if ($next === '' || str_contains($next, '\\') || str_starts_with($next, '//')) {
            return null;
        }

        $parts = parse_url($next);

        if ($parts === false) {
            return null;
        }

        if (isset($parts['host'])) {
            if ($parts['host'] !== $request->getHost() || ! in_array($parts['scheme'] ?? '', ['http', 'https'], true)) {
                return null;
            }
        } elseif (isset($parts['scheme']) || ! str_starts_with($next, '/')) {
            return null;
        }

        return ($parts['path'] ?? '/').(isset($parts['query']) ? '?'.$parts['query'] : '');
    }
}
