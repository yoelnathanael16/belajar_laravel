<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Dipakai middleware "can:admin" di routes/web.php
        Gate::define('admin', fn (User $user) => $user->isAdmin());

        // @rupiah($angka) -> Rp1.480.000
        Blade::directive('rupiah', fn (string $angka) => "<?php echo 'Rp' . number_format({$angka}, 0, ',', '.'); ?>");

        // Email lupa kata sandi dalam bahasa Indonesia
        ResetPassword::toMailUsing(fn (User $user, string $token) => (new MailMessage)
            ->subject('Atur ulang kata sandi Pawon Ratu Roso')
            ->greeting("Halo {$user->nama},")
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda.')
            ->action('Buat Kata Sandi Baru', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Tautan ini berlaku 60 menit. Abaikan email ini bila Anda tidak memintanya.'));

        // Angka di menu Pesanan pada sidebar admin
        View::composer('admin.layout', fn ($view) => $view->with(
            'jumlahMenunggu',
            Booking::where('status', 'menunggu')->count(),
        ));
    }
}