<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Pilihan pemesan: DP minimal (lihat Booking::DP_MINIMAL) atau langsung lunas
            $table->enum('pembayaran', ['dp', 'lunas'])->default('dp')->after('total_harga');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('pembayaran');
        });
    }
};
