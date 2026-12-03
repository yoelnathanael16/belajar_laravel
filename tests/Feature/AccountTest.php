<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/** Lupa kata sandi dan ubah profil. */
class AccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_forgot_password_sends_link_and_resets_password(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'sari@example.com']);

        $this->get('/lupa-kata-sandi')->assertOk()->assertSee('Lupa Kata Sandi');
        $this->post('/lupa-kata-sandi', ['email' => 'SARI@example.com'])->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use (&$token) {
            $token = $n->token;

            return true;
        });

        $this->get("/atur-ulang-kata-sandi/{$token}?email=sari@example.com")->assertOk()->assertSee('Kata Sandi Baru');
        $this->post('/atur-ulang-kata-sandi', [
            'token' => $token, 'email' => 'sari@example.com', 'password' => 'rahasia-baru', 'password_confirmation' => 'rahasia-baru',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('rahasia-baru', $user->fresh()->password));
    }

    public function test_unknown_email_gets_the_same_message(): void
    {
        Notification::fake();

        $this->post('/lupa-kata-sandi', ['email' => 'tidak-ada@example.com'])->assertSessionHas('status')->assertSessionHasNoErrors();
        Notification::assertNothingSent();
    }

    public function test_wrong_token_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post('/atur-ulang-kata-sandi', [
            'token' => 'salah', 'email' => $user->email, 'password' => 'rahasia-baru', 'password_confirmation' => 'rahasia-baru',
        ])->assertSessionHasErrors('email');
        $this->assertFalse(Hash::check('rahasia-baru', $user->fresh()->password));
    }

    public function test_customer_updates_profile(): void
    {
        $user = User::factory()->create();
        $lain = User::factory()->create(['email' => 'dipakai@example.com']);

        $this->actingAs($user)->put('/profil', ['nama' => 'Sari Wulandari', 'email' => 'Sari.Baru@example.com', 'no_whatsapp' => '081211112222'])
            ->assertRedirect(route('profile'))->assertSessionHasNoErrors();
        $this->assertSame(['Sari Wulandari', 'sari.baru@example.com', '081211112222'], [$user->fresh()->nama, $user->fresh()->email, $user->fresh()->no_whatsapp]);

        $this->actingAs($user)->put('/profil', ['nama' => 'Sari', 'email' => $lain->email, 'no_whatsapp' => '12345'])
            ->assertSessionHasErrors(['email', 'no_whatsapp']);
    }
}
