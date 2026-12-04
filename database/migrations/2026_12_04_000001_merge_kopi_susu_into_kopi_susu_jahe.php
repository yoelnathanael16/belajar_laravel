<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menu "Kopi Susu" dihapus dan digantikan "Kopi Susu Jahe".
 * Database yang sudah terisi: booking dan ulasan Kopi Susu dipindah ke Kopi Susu Jahe, lalu Kopi Susu dihapus.
 * Database baru tidak terpengaruh: menu.json sudah tidak berisi kopi-susu.
 */
return new class extends Migration
{
    public function up(): void
    {
        $lama = DB::table('menus')->where('slug', 'kopi-susu')->first();
        $baru = DB::table('menus')->where('slug', 'kopi-susu-jahe')->first();
        if (! $lama || ! $baru) {
            return;
        }

        DB::transaction(function () use ($lama, $baru) {
            // Item booking: bila satu booking memesan keduanya (suhu sama), jumlahnya disatukan
            foreach (DB::table('booking_items')->where('menu_id', $lama->id)->get() as $item) {
                $ada = DB::table('booking_items')->where('booking_id', $item->booking_id)
                    ->where('menu_id', $baru->id)->where('dingin', $item->dingin)->first();
                if ($ada) {
                    DB::table('booking_items')->where('id', $ada->id)->update([
                        'qty' => $ada->qty + $item->qty,
                        'subtotal' => $ada->subtotal + $item->subtotal,
                    ]);
                    DB::table('booking_items')->where('id', $item->id)->delete();
                } else {
                    DB::table('booking_items')->where('id', $item->id)->update(['menu_id' => $baru->id]);
                }
            }

            // Ulasan unik per (user, menu): bila pengguna sudah mengulas Kopi Susu Jahe, ulasan Kopi Susu dibuang
            $sudah = DB::table('reviews')->where('menu_id', $baru->id)->pluck('user_id');
            DB::table('reviews')->where('menu_id', $lama->id)->whereIn('user_id', $sudah)->delete();
            DB::table('reviews')->where('menu_id', $lama->id)->update(['menu_id' => $baru->id]);

            DB::table('menus')->where('id', $lama->id)->delete();
        });
    }

    public function down(): void
    {
        // Tidak bisa dipisah lagi: booking dan ulasan sudah disatukan ke kopi-susu-jahe.
    }
};
