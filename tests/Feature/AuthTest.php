<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(MenuSeeder::class);
    }

    private function registerData(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Budi Santoso',
            'email' => 'Budi@Example.com ',
            'no_whatsapp' => '081234567890',
            'password' => 'rahasia123',
        ], $overrides);
    }

    public function test_register_creates_customer_and_logs_in(): void
    {
        $this->post('/daftar', $this->registerData(['role' => 'admin']))
            ->assertRedirect(route('profile'));

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('customer', $user->role);
        $this->assertSame('081234567890', $user->no_whatsapp);
        $this->assertNotSame('rahasia123', $user->password);
    }

    public function test_register_rejects_duplicate_email_short_password_and_bad_whatsapp(): void
    {
        User::factory()->create(['email' => 'budi@example.com']);

        $this->from('/daftar')->post('/daftar', $this->registerData())
            ->assertRedirect('/daftar')
            ->assertSessionHasErrors(['email' => 'Email ini sudah terdaftar. Silakan masuk.']);

        $this->post('/daftar', $this->registerData(['email' => 'baru@example.com', 'password' => '123']))
            ->assertSessionHasErrors(['password' => 'Kata sandi minimal 6 karakter.']);

        $this->post('/daftar', $this->registerData(['email' => 'baru@example.com', 'no_whatsapp' => '12345']))
            ->assertSessionHasErrors('no_whatsapp');

        $this->assertGuest();
    }

    public function test_login_with_correct_password(): void
    {
        $user = User::factory()->create(['email' => 'sari@example.com']);

        $this->post('/masuk', ['email' => 'SARI@example.com', 'password' => 'password'])
            ->assertRedirect(route('profile'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_wrong_password_shows_error(): void
    {
        User::factory()->create(['email' => 'sari@example.com']);

        $this->from('/masuk')->post('/masuk', ['email' => 'sari@example.com', 'password' => 'salah'])
            ->assertRedirect('/masuk')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

        $this->assertGuest();

        // Pesan error juga tampil di halaman setelah redirect, email tetap terisi.
        $this->followingRedirects()
            ->from('/masuk')
            ->post('/masuk', ['email' => 'sari@example.com', 'password' => 'salah'])
            ->assertSee('Email atau kata sandi salah.')
            ->assertSee('value="sari@example.com"', false);
    }

    public function test_login_follows_next_on_same_site_only(): void
    {
        User::factory()->create(['email' => 'sari@example.com']);
        $creds = ['email' => 'sari@example.com', 'password' => 'password'];

        $this->post('/masuk', $creds + ['next' => route('booking')])
            ->assertRedirect(route('booking'));
        $this->post('/keluar');

        $this->post('/masuk', $creds + ['next' => '/booking'])
            ->assertRedirect(route('booking'));
        $this->post('/keluar');

        foreach (['https://evil.example/booking', '//evil.example', '/\\evil.example', 'javascript:alert(1)'] as $bad) {
            $this->post('/masuk', $creds + ['next' => $bad])
                ->assertRedirect(route('profile'));
            $this->post('/keluar');
        }
    }

    public function test_guest_is_sent_to_login_and_back_to_profile(): void
    {
        User::factory()->create(['email' => 'sari@example.com']);

        $this->get('/profil')->assertRedirect(route('login'));

        $this->post('/masuk', ['email' => 'sari@example.com', 'password' => 'password'])
            ->assertRedirect(route('profile'));
    }

    public function test_explicit_next_wins_over_earlier_intended_url(): void
    {
        User::factory()->create(['email' => 'sari@example.com']);

        // Tamu sempat membuka /profil (tersimpan sebagai url.intended), lalu login dari tombol di halaman booking.
        $this->get('/profil')->assertRedirect(route('login'));

        $this->post('/masuk', ['email' => 'sari@example.com', 'password' => 'password', 'next' => route('booking')])
            ->assertRedirect(route('booking'));
    }

    public function test_logged_in_user_is_redirected_away_from_login_and_register(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/masuk')->assertRedirect(route('profile'));
        $this->get('/daftar')->assertRedirect(route('profile'));
    }

    public function test_logout(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/keluar')->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_navbar_shows_profile_link_only_when_logged_in(): void
    {
        $this->get('/')->assertDontSee('class="prof-l', false)->assertSee(route('register'), false);

        $user = User::factory()->create(['nama' => 'Sari']);

        $this->actingAs($user)->get('/')
            ->assertSee('class="prof-l', false)
            ->assertSee('data-user="', false)
            ->assertSee('&quot;name&quot;:&quot;Sari&quot;', false);
    }
}
