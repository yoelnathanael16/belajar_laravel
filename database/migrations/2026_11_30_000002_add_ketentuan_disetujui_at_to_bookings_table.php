<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Kapan pemesan mencentang Syarat & Ketentuan (DP, batal, tidak datang). Kosong untuk booking lama.
            $table->timestamp('ketentuan_disetujui_at')->nullable()->after('alasan_penolakan');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('ketentuan_disetujui_at');
        });
    }
};
