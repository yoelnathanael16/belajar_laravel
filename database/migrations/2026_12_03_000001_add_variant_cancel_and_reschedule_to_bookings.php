<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_items', function (Blueprint $table) {
            // Minuman yang punya harga dingin bisa dipesan panas dan dingin dalam satu booking
            $table->boolean('dingin')->default(false)->after('qty');
        });

        Schema::table('bookings', function (Blueprint $table) {
            // dibatalkan: oleh pelanggan (Pesanan Saya) atau admin, sebelum hari acara
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'ditolak', 'selesai', 'dibatalkan'])
                ->default('menunggu')->change();
            // Ganti tanggal hanya satu kali (Syarat & Ketentuan), dicatat saat admin mengubah jadwal
            $table->timestamp('jadwal_diganti_at')->nullable()->after('jam');
        });
    }

    public function down(): void
    {
        Schema::table('booking_items', fn (Blueprint $table) => $table->dropColumn('dingin'));
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('jadwal_diganti_at');
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'ditolak', 'selesai'])->default('menunggu')->change();
        });
    }
};
