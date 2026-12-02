# Tentang Kami Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Tata ulang halaman `/tentang-kami` untuk calon pemesan acara rombongan: pembuka baru, bagian Fasilitas (mosaik foto), ulasan asli, dan ajakan booking. Angka di halaman ini dan di Beranda diambil dari database.

**Architecture:** Satu class baru `App\Support\AboutStats` menghitung angka (rating, jumlah ulasan, jumlah menu, rentang tamu) dan memilih ulasan unggulan. `PageController::home()` dan `about()` mengirim hasilnya ke Blade. Angka dirender lewat satu partial yang dipakai kedua halaman. Gaya baru ditambahkan di `style.css` dan `mobile.css` dengan token yang sudah ada, tanpa JavaScript baru.

**Tech Stack:** Laravel 12 (Blade, Eloquent), Vite, PHPUnit Feature tests (SQLite in-memory, `$seed = true`).

**Spec:** `docs/superpowers/specs/2026-12-02-tentang-kami-design.md`

## Global Constraints

- Warna hanya dari token di `resources/css/pawon/tokens.css`. **Tidak ada biru.**
- Info parkir dan jam buka: pil rata tengah, **tanpa ikon atau emoji**.
- Kapasitas tidak ditulis sebagai angka. Area makan cukup disebut "luas".
- Satu `h1` per halaman: "Setiap rasa ada ceritanya".
- Nama pemberi ulasan hanya **nama depan** (`strtok($nama, ' ')`), sama seperti `MenuCatalog`.
- Gambar lewat `Vite::asset('resources/images/pawon/<file>')`. Setiap `<img>` punya `alt` deskriptif, dan gambar di bawah layar pertama memakai `loading="lazy"`.
- Breakpoint mengikuti yang sudah ada: 980px (`style.css`) dan 760px (`mobile.css`).
- Commit tanpa baris atribusi Claude. Stage hanya file milik task: `PAWON.md` (staged dihapus) dan `README.md` milik pengguna, **jangan ikut di-commit**.

## Review Focus

1. **Database belum punya ulasan sama sekali:** rating tidak tampil, tidak ada error pembagian, dan bagian "Kata pelanggan" hilang. Diuji di Task 1 dan Task 2.
2. **Komentar berisi HTML** (`<script>`): tampil sebagai teks, tidak dieksekusi. Diuji di Task 2.
3. **Komentar panjang (sampai 500 karakter):** kartu ulasan tetap sejajar. Kutipan dipotong dengan CSS (`-webkit-line-clamp:5`), dicek di Task 4.
4. **Layar HP ≤760px:** mosaik jadi satu kolom, teks di atas foto tetap terbaca, dan tidak ada scroll horizontal. Dicek di Task 4.
5. **Beranda dan Tentang Kami harus menampilkan angka yang sama** saat data berubah. Diuji di Task 3.

---

### Task 1: `AboutStats`: angka dan ulasan unggulan

**Files:**
- Create: `app/Support/AboutStats.php`
- Test: `tests/Feature/AboutStatsTest.php`

**Interfaces:**
- Produces:
  - `AboutStats::angka(): array{rating: ?float, ulasan: int, menu: int, tamu: string}`
  - `AboutStats::ulasanPilihan(int $limit = 3): list<array{nama: string, menu: string, rating: int, komentar: string}>`
  - Kedua method di-resolve lewat container (`app(AboutStats::class)`) atau constructor injection.

- [ ] **Step 1: Tulis tes yang gagal** di `tests/Feature/AboutStatsTest.php` (`use RefreshDatabase; protected $seed = true;`)

```php
public function test_angka_follow_the_database(): void
{
    $angka = app(AboutStats::class)->angka();

    $this->assertSame(Menu::where('tersedia', true)->count(), $angka['menu']);
    $this->assertSame(Review::count(), $angka['ulasan']);
    $this->assertSame(round((float) Review::avg('rating'), 1), $angka['rating']);
    $this->assertSame('35-100+', $angka['tamu']);

    Menu::where('slug', 'botok-ontong')->update(['tersedia' => false]);
    $this->assertSame($angka['menu'] - 1, app(AboutStats::class)->angka()['menu']);
}

public function test_rating_is_null_without_reviews(): void
{
    Review::query()->delete();

    $angka = app(AboutStats::class)->angka();
    $this->assertNull($angka['rating']);
    $this->assertSame(0, $angka['ulasan']);
    $this->assertSame([], app(AboutStats::class)->ulasanPilihan());
}

public function test_featured_reviews_are_recent_good_and_commented(): void
{
    Review::query()->delete();
    $budi = User::factory()->create(['nama' => 'Budi Santoso']);
    $booking = Booking::factory()->for($budi)->selesai()->withItems(4)->create();
    [$m1, $m2, $m3, $m4] = $booking->items->pluck('menu_id')->all();
    $buat = fn ($menu, $rating, $komentar, $menitLalu) => Review::create([
        'user_id' => $budi->id, 'menu_id' => $menu, 'booking_id' => $booking->id,
        'rating' => $rating, 'komentar' => $komentar,
    ])->forceFill(['created_at' => now()->subMinutes($menitLalu)])->save();

    $buat($m1, 5, 'Lama tapi bagus', 30);
    $buat($m2, 3, 'Biasa saja', 1);       // rating < 4: tidak tampil
    $buat($m3, 5, null, 2);               // tanpa komentar: tidak tampil
    $buat($m4, 4, 'Terbaru', 3);

    $ulasan = app(AboutStats::class)->ulasanPilihan();

    $this->assertSame(['Terbaru', 'Lama tapi bagus'], array_column($ulasan, 'komentar'));
    $this->assertSame('Budi', $ulasan[0]['nama']);
    $this->assertSame(Menu::find($m4)->nama_menu, $ulasan[0]['menu']);
    $this->assertSame(4, $ulasan[0]['rating']);
    $this->assertCount(1, app(AboutStats::class)->ulasanPilihan(1));
}
```

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `php artisan test --filter=AboutStatsTest`
Expected: FAIL, `Class "App\Support\AboutStats" not found`

- [ ] **Step 3: Implementasikan `App\Support\AboutStats`**

- `angka()`: `menu` = jumlah menu dengan `tersedia = true`. `ulasan` = `Review::count()`. `rating` = rata-rata dibulatkan 1 desimal, atau `null` bila belum ada ulasan.
  `tamu` diturunkan dari `Booking::JUMLAH_TAMU`: angka pertama dari pilihan pertama (`35`) dan angka dari pilihan terakhir ditambah `+` (`100+`), digabung dengan `-`.
- `ulasanPilihan()`: `rating >= 4`, `komentar` tidak null dan tidak kosong, urut `created_at` terbaru lalu `id` terbaru, `limit($limit)`.
  Eager load `user:id,nama` dan `menu:id,nama_menu`. Nama = `strtok($user->nama, ' ')`.

- [ ] **Step 4: Jalankan dan pastikan lolos**

Run: `php artisan test --filter=AboutStatsTest`
Expected: PASS (3 tests)

- [ ] **Step 5: Commit**

```bash
git add app/Support/AboutStats.php tests/Feature/AboutStatsTest.php
git commit -m "Add AboutStats for live about-page numbers and featured reviews"
```

---

### Task 2: Halaman Tentang Kami baru

**Files:**
- Modify: `app/Http/Controllers/PageController.php` (`about()`)
- Modify: `resources/views/pawon/about.blade.php` (ditulis ulang)
- Create: `resources/views/pawon/partials/stats.blade.php`
- Add (sudah ada di disk, belum di-commit): `resources/images/pawon/seating.jpeg`, `photo-area.jpeg`, `playground.jpeg`
- Modify: `resources/css/pawon/style.css` (bagian `Tentang Kami`), `resources/css/pawon/mobile.css` (`@media (max-width:760px)`)
- Test: `tests/Feature/AboutPageTest.php`

**Interfaces:**
- Consumes: `AboutStats::angka()`, `AboutStats::ulasanPilihan()` (Task 1)
- Produces: partial `pawon.partials.stats` dengan variabel `$angka` (bentuk `angka()`) dan `$denganTamu` (bool, default `false`).
  Partial merender `<div class="stats">` dengan urutan: rating (hanya bila tidak null, label "dari {ulasan} ulasan"), menu (label "Menu rumahan"), lalu tamu (hanya bila `$denganTamu`, label "Tamu per acara").

- [ ] **Step 1: Tulis tes yang gagal** di `tests/Feature/AboutPageTest.php` (`use RefreshDatabase; protected $seed = true;`, `withoutVite()` di `setUp`)

```php
public function test_about_page_shows_sections_and_live_numbers(): void
{
    $angka = app(AboutStats::class)->angka();

    $this->get('/tentang-kami')->assertOk()
        ->assertSeeInOrder([
            'Setiap rasa ada ceritanya',
            number_format($angka['rating'], 1), "dari {$angka['ulasan']} ulasan",
            (string) $angka['menu'], 'Menu rumahan', '35-100+', 'Tamu per acara',
            'Ruang lapang untuk acara bersama',
            'Area Makan Luas', 'Spot Foto Jendela Roso', 'Playground Anak',
            'Parkir motor dan mobil yang luas', 'Buka setiap hari 08.00 - 17.00 WIB',
            'Mereka sudah merasakannya',
            'Rencanakan acara Anda di sini',
        ])
        ->assertSee(route('booking'), false)
        ->assertSee('https://wa.me/6281213865343', false)
        ->assertDontSee('40+');
}

public function test_featured_reviews_show_first_name_and_escape_html(): void
{
    Review::query()->delete();
    $user = User::factory()->create(['nama' => 'Sari Wulandari']);
    $booking = Booking::factory()->for($user)->selesai()->withItems(1)->create();
    Review::create(['user_id' => $user->id, 'menu_id' => $booking->items->first()->menu_id,
        'booking_id' => $booking->id, 'rating' => 5, 'komentar' => '<script>alert(1)</script> Enak']);

    $this->get('/tentang-kami')
        ->assertSee('Sari')->assertDontSee('Wulandari')
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;', false);
}

public function test_reviews_and_rating_hidden_when_there_are_none(): void
{
    Review::query()->delete();

    $this->get('/tentang-kami')->assertOk()
        ->assertDontSee('Mereka sudah merasakannya')
        ->assertDontSee('dari 0 ulasan')
        ->assertSee('Menu rumahan');
}
```

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `php artisan test --filter=AboutPageTest`
Expected: FAIL (teks "Setiap rasa ada ceritanya" tidak ditemukan)

- [ ] **Step 3: Kirim data dari `PageController::about(AboutStats $stats): View`**

View `pawon.about` menerima `angka` (`$stats->angka()`) dan `ulasan` (`$stats->ulasanPilihan()`).

- [ ] **Step 4: Buat partial `pawon/partials/stats.blade.php`** sesuai blok Interfaces di atas. Rating ditampilkan dengan `number_format($angka['rating'], 1)`.

- [ ] **Step 5: Tulis ulang `about.blade.php`** dengan empat `<section>`. Teks persis seperti di spec bagian "Susunan halaman":
  1. `section.wrap.band` > `.about.about-intro`: teks (label `.eyebrow` "Tentang Kami", `h1`, `p.intro` dengan paragraf + kalimat tambahan dari spec, lalu `@include('pawon.partials.stats', ['angka' => $angka, 'denganTamu' => true])`), dan foto `about.jpg`.
  2. `section.band.paper.facilities`: label, `h2`, pengantar, `.mosaic` berisi tiga `figure.mosaic-tile` (yang pertama memakai `.is-big`) dengan `img` + `figcaption` (`h3` + `p`), lalu `ul.facility-notes` berisi dua `li`.
  3. `@if (count($ulasan))` `section.wrap.band.testimonials`: label, `h2`, tiga `blockquote.review-card` (bintang `★`/`☆` dengan `aria-label="{rating} dari 5 bintang"`, `<p>` komentar, `<cite>` "{nama} · {menu}").
  4. `section.bookband.about-cta`: `h2`, `p`, `a.btn` ke `route('booking')`, dan `a.btn` WhatsApp.

  Teks `alt`:
  - `seating.jpeg`: "Area makan beratap anyaman bambu dengan meja kayu panjang"
  - `photo-area.jpeg`: "Spot foto Jendela Roso berdinding bata merah di taman"
  - `playground.jpeg`: "Playground anak dengan perosotan dan matras warna-warni"

- [ ] **Step 6: Tambah gaya di `style.css`** di bawah komentar `/* ---------- Tentang Kami ---------- */`. Gaya `.about` milik Beranda **jangan diubah**; semua perubahan untuk halaman ini lewat modifier.
  - `.about-intro`: foto `aspect-ratio:4/3`. `.about-intro .intro` memakai `--role-intro`, `max-width:46ch`, warna `--muted`.
  - `.mosaic`: grid `minmax(0,1.6fr) minmax(0,1fr)`, dua baris, `gap:var(--s-4)`, `height:clamp(380px,40vw,520px)`. `.is-big` memakai `grid-row:1/3`.
    `figcaption` diletakkan `position:absolute` di bawah, dengan gradasi `linear-gradient(transparent, rgb(40 22 10 / .85))`. `h3` berwarna `--on-wood`, teks `--on-wood-muted`.
  - `.facility-notes`: flex, `justify-content:center`, pil berlatar `--cream` dengan garis `--line`.
  - `.testimonials`: grid 3 kolom, kartu berlatar `--paper`, `--sh-1`, `--r-md`. Bintang berwarna `--clay`. Kutipan memakai `--font-head` dengan `-webkit-line-clamp:5`.
  - `.about-cta`: layout flex sebaris dengan tombol di kanan. Tombol WhatsApp versi garis luar (`border:1.5px solid var(--on-wood-muted)`, latar transparan).

  Di `@media (max-width:760px)` dalam `mobile.css`:
  - `.mosaic`: satu kolom, `height:auto`, tiap tile `aspect-ratio:4/3`, `.is-big` `grid-row:auto`.
  - `.testimonials`: satu kolom.
  - `.about-cta`: bertumpuk, tombol selebar penuh.

- [ ] **Step 7: Jalankan dan pastikan lolos**

Run: `php artisan test --filter='AboutPageTest|PawonPagesTest'`
Expected: PASS

- [ ] **Step 8: Commit**

```bash
git add app/Http/Controllers/PageController.php resources/views/pawon/about.blade.php resources/views/pawon/partials/stats.blade.php resources/images/pawon/seating.jpeg resources/images/pawon/photo-area.jpeg resources/images/pawon/playground.jpeg resources/css/pawon/style.css resources/css/pawon/mobile.css tests/Feature/AboutPageTest.php
git commit -m "Redesign Tentang Kami with facilities, live numbers, reviews and booking CTA"
```

---

### Task 3: Angka Beranda dari data yang sama

**Files:**
- Modify: `app/Http/Controllers/PageController.php` (`home()`)
- Modify: `resources/views/pawon/home.blade.php` (blok `.stats`)
- Test: `tests/Feature/AboutPageTest.php`

**Interfaces:**
- Consumes: `AboutStats::angka()` (Task 1), partial `pawon.partials.stats` (Task 2)

- [ ] **Step 1: Tulis tes yang gagal**

```php
public function test_home_and_about_show_the_same_numbers(): void
{
    Menu::where('slug', 'pepes-tuna')->update(['tersedia' => false]);
    $angka = app(AboutStats::class)->angka();

    foreach (['/', '/tentang-kami'] as $url) {
        $this->get($url)->assertOk()
            ->assertSee("dari {$angka['ulasan']} ulasan")
            ->assertSeeInOrder([(string) $angka['menu'], 'Menu rumahan'])
            ->assertDontSee('40+');
    }
}
```

- [ ] **Step 2: Jalankan dan pastikan gagal**

Run: `php artisan test --filter=test_home_and_about_show_the_same_numbers`
Expected: FAIL (Beranda masih menampilkan "40+")

- [ ] **Step 3: Implementasikan.** `home()` menerima `AboutStats` dan mengirim `angka`. Ganti blok `<div class="stats">…</div>` di `home.blade.php` dengan `@include('pawon.partials.stats', ['angka' => $angka])`. Rentang tamu tidak tampil di Beranda.

- [ ] **Step 4: Jalankan seluruh tes**

Run: `php artisan test`
Expected: semua PASS (sebelumnya 43 tes, ditambah 3 + 3 + 1 tes baru = 50)

- [ ] **Step 5: Commit**

```bash
git add app/Http/Controllers/PageController.php resources/views/pawon/home.blade.php tests/Feature/AboutPageTest.php
git commit -m "Show live rating and menu count on the homepage"
```

---

### Task 4: Cek tampilan di browser

**Files:** tidak ada (kecuali perbaikan CSS yang ditemukan di task ini, di-commit dengan pesan `Fix Tentang Kami layout on <ukuran>`)

- [ ] **Step 1:** Jalankan `npm run build` (atau pastikan dev server Vite berjalan), lalu buka konfigurasi `laravel` di `.claude/launch.json` (port 8010) dan kunjungi `/tentang-kami`.
- [ ] **Step 2: Desktop (lebar ≥1200px).** Bandingkan dengan mockup `halaman-lengkap-v4`. Pastikan:
  - mosaik terdiri dari satu foto besar di kiri dan dua foto di kanan;
  - pil parkir dan jam buka ada di tengah;
  - tidak ada warna biru;
  - satu `h1`.
- [ ] **Step 3: Komentar panjang.** Lewat tinker, ubah satu ulasan unggulan menjadi komentar 500 karakter. Kartu harus tetap sejajar (dipotong 5 baris), lalu kembalikan nilainya.
- [ ] **Step 4: HP (375px, preset `mobile`).** Pastikan:
  - mosaik satu kolom dengan teks terbaca;
  - `document.documentElement.scrollWidth === innerWidth` (tidak ada scroll horizontal);
  - ajakan booking bertumpuk.

  Kembalikan viewport ke `desktop` setelah selesai.
- [ ] **Step 5:** Beranda masih tampil seperti sebelumnya, kecuali angkanya.
