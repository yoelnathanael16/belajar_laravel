<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            // Cerita singkat menu, tampil di detail menu (keterangan tetap untuk satu baris di kartu)
            $table->text('deskripsi')->nullable()->after('keterangan');
            // Bahan dan bumbu utama, dipisah koma, mis. "Jantung pisang, kelapa parut, daun salam"
            $table->text('bahan')->nullable()->after('deskripsi');
            // Label Best Seller dicentang admin
            $table->boolean('best_seller')->default(false)->after('favorit');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'bahan', 'best_seller']);
        });
    }
};
