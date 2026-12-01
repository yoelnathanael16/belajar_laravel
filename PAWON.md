# Pawon Ratu Roso di Laravel

Frontend Pawon Ratu Roso dilayani lewat Blade + Vite. Menu, akun, dan booking disimpan di database.

## Menjalankan

```bash
composer install
npm install
cp .env.example .env    # sekali saja, lalu: php artisan key:generate
touch database/database.sqlite   # kalau memakai SQLite (DB_CONNECTION=sqlite)
php artisan migrate --seed       # buat tabel + isi menu, akun demo, dan booking contoh
npm run dev          # atau: npm run build
php artisan serve    # buka http://127.0.0.1:8000
```

Setelah menarik perubahan yang menambah migration, jalankan `php artisan migrate`.
Untuk mengulang database dari nol: `php artisan migrate:fresh --seed` (semua data hilang).

Akun demo dari `UserSeeder` (kata sandi `password`): `admin@example.com` dan `customer@example.com`.

Halaman: `/`, `/tentang-kami`, `/menu`, `/booking`, `/hubungi-kami`, `/masuk`, `/daftar`, `/profil`.
Halaman latihan Bootstrap yang lama ada di `/welcome`.

## Struktur

| Lokasi | Isi |
| --- | --- |
| `routes/web.php` | rute halaman (`home`, `about`, `menu`, `booking`, `contact`, `login`, `register`, `profile`) dan rute POST (`login.store`, `register.store`, `logout`, `booking.store`) |
| `app/Http/Controllers/PageController.php` | satu method per halaman |
| `app/Http/Controllers/AuthController.php` | masuk, daftar, keluar |
| `app/Http/Controllers/BookingController.php` | simpan booking dari wizard (balasan JSON) |
| `app/Models/` | `User`, `Menu`, `Booking`, `BookingItem` |
| `app/Support/MenuCatalog.php` | membaca tabel `menus` dan mengembalikan bentuk yang sama dengan `menu.json` |
| `database/migrations/` | tabel `users`, `menus`, `bookings`, `booking_items` (+ `cache`, `jobs`, `sessions`) |
| `database/seeders/` | `UserSeeder`, `MenuSeeder`, `BookingSeeder` |
| `resources/data/menu.json` | sumber data untuk `MenuSeeder`: 54 menu + daftar menu favorit |
| `resources/views/pawon/` | `layouts/app`, `partials/header`, `partials/footer`, satu view per halaman |
| `resources/css/pawon.css` | entry CSS (mengimpor `pawon/style.css` dan `pawon/mobile.css`) |
| `resources/js/pawon/` | skrip halaman (modul) + `pages/*.js` sebagai entry Vite per halaman |
| `resources/images/pawon/` | foto dan logo, dipakai lewat `Vite::asset()` / `Pawon.img()` |

## Cara kerja singkat

- Layout mengirim peta URL ke JS lewat `data-routes`, nama halaman aktif lewat `data-page`, dan pengguna yang
  sedang masuk lewat `data-user` (`{name, email}` atau `null`) di `<body>`. `Pawon.me()` membaca `data-user`.
- **Menu**: tabel `menus` diisi `MenuSeeder` dari `menu.json`. Untuk mengubah menu, edit `menu.json` lalu jalankan
  `php artisan db:seed --class=MenuSeeder` (baris dicocokkan lewat `slug`, jadi tidak dobel).
  Menu dengan `tersedia = false` tidak ditampilkan dan tidak bisa dipesan.
  Data dikirim Blade sebagai `<script type="application/json" id="pawon-menu">`, dibaca oleh `menu-data.js`.
- **Akun**: form `/masuk` dan `/daftar` adalah form POST biasa (dengan `@csrf`). `/profil` memerlukan login;
  pengguna yang sudah masuk diarahkan dari `/masuk` dan `/daftar` ke profil. Setelah masuk, pengguna kembali ke
  `?next=` (hanya URL di situs ini) atau ke profil.
- **Booking**: wizard di `/booking` mengirim `POST /booking` lewat `fetch` (token dari `<meta name="csrf-token">`).
  Harga dan total dihitung ulang di server dari tabel `menus`; kode pesanan (`BK-YYYYMMDD-XXXXX`) juga dibuat
  server. Setelah tersimpan, WhatsApp admin dibuka dengan kode dan total dari server.
  Jumlah tamu disimpan sebagai batas bawah rentang (lihat `Booking::RENTANG_TAMU`).
- **Pesanan Saya** di `/profil` diambil dari tabel `bookings` milik pengguna, dikirim sebagai
  `<script type="application/json" id="pawon-orders">`, dan dibaca oleh `profile.js`.
  Tab "Sedang diproses" berisi status `menunggu` dan `dikonfirmasi`; sisanya masuk "Riwayat".
- Halaman Pawon tidak memuat Bootstrap (`resources/css/app.css` tetap untuk halaman latihan), agar reset Bootstrap tidak mengubah tampilan.
- Form **Hubungi Kami** masih menyimpan pesan di `localStorage` browser (`pawon_messages`), belum ke database.

## Tes

```bash
php artisan test
```

Tes memakai SQLite di memori (`phpunit.xml`), jadi tidak mengubah database lokal.
