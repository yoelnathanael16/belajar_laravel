# Foto Menu: Import ke Storage — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Perintah `php artisan menu:import-foto {folder}` yang memasang foto menu ke disk `public` (seperti upload admin), dan MenuSeeder yang tidak menimpa foto unggahan.

**Architecture:** Satu command class dengan pemetaan nama file → slug sebagai konstanta. Foto diperkecil dengan GD lalu ditulis ke `Storage::disk('public')` di `menu/`, kolom `foto` diisi path itu. MenuSeeder hanya mengisi `foto` dari `menu.json` bila foto saat ini bukan unggahan.

**Tech Stack:** Laravel 13, PHP 8.3, GD, PHPUnit 12.

**Spec:** `docs/superpowers/specs/2026-12-02-menu-photos-design.md`

## Global Constraints

- Sisi terpanjang hasil maks 1200px; JPEG kualitas 82; foto yang lebih kecil tidak diperbesar.
- Path tersimpan: `menu/<nama-acak>.jpg` di disk `public` (format sama dengan `$file->store('menu', 'public')`).
- Foto unggahan = `foto` mengandung `/`. Foto bawaan (tanpa `/`) tidak pernah dihapus.
- Pesan output command dalam Bahasa Indonesia.

## Review Focus

- Foto HP dengan tag EXIF orientation → hasil harus tegak (putar sesuai tag sebelum resize).
- Command dijalankan dua kali → foto unggahan lama dihapus, tidak menumpuk file yatim.
- Satu file untuk dua menu → dua file terpisah di storage, path berbeda.
- Folder tidak ada → keluar dengan kode gagal dan pesan jelas, DB tidak berubah.
- `db:seed` ulang setelah import → foto unggahan tetap; menu dengan foto bawaan/null tetap diisi dari menu.json.

---

### Task 1: Command `menu:import-foto`

**Files:**
- Create: `app/Console/Commands/ImportMenuFoto.php`
- Test: `tests/Feature/ImportMenuFotoTest.php`

**Interfaces:**
- Produces: `ImportMenuFoto::PETA` — `array<string, list<string>>` nama file (dengan `.jpg`) → slug; signature `menu:import-foto {folder}`.

- [ ] **Step 1: Write failing tests** (RefreshDatabase, `$seed = true`, `Storage::fake('public')`, folder temp berisi gambar dari `imagecreatetruecolor` + `imagejpeg`):
  - `test_imports_and_resizes_mapped_photos`: `Ayam Goreng.jpg` 2000×4000 → `ayam-goreng.foto` diawali `menu/`, file ada, `getimagesize` tinggi 1200 lebar 600.
  - `test_one_file_fills_several_menus_with_separate_copies`: `Tempe Mendoan.jpg` → `mendoan` dan `mendoan-12k` punya path berbeda, keduanya ada.
  - `test_replaces_previous_upload_but_keeps_bundled_photo`: `botok-ontong.foto = 'menu/lama.jpg'` (file dibuat di fake disk) → setelah import file lama hilang; `Garang Asem.jpg` → `garang-asem` berubah dari `garang.jpg`, dan tidak ada yang menghapus `resources/images/pawon/garang.jpg`.
  - `test_missing_files_are_skipped`: folder hanya berisi `Weci.jpg` → exit 0, hanya `weci` berubah.
  - `test_fails_when_folder_missing`: exit code 1, tidak ada menu yang `foto`-nya diawali `menu/`.
- [ ] **Step 2:** `php artisan test --filter=ImportMenuFotoTest` → FAIL (command not defined).
- [ ] **Step 3: Implement** `handle(): int`. Isi `PETA` persis tabel Pemetaan di spec. Per file: `imagecreatefromjpeg`; bila `exif_read_data` tersedia, putar sesuai Orientation 3/6/8; `imagescale` bila sisi terpanjang > 1200; tulis ke buffer `imagejpeg(..., 82)`; untuk tiap slug: hapus foto lama bila mengandung `/`, `Storage::disk('public')->put('menu/'.Str::random(40).'.jpg', $buffer)`, simpan. Slug tak ada di DB / file tak ada → `warn` dan lanjut. Akhiri dengan ringkasan jumlah menu diperbarui.
- [ ] **Step 4:** test di atas → PASS.
- [ ] **Step 5: Commit** `Add menu:import-foto command`.

### Task 2: MenuSeeder tidak menimpa foto unggahan

**Files:**
- Modify: `database/seeders/MenuSeeder.php`
- Test: `tests/Feature/DatabaseSeederTest.php`

- [ ] **Step 1: Write failing test** `test_reseeding_keeps_uploaded_photos`: set `nasi-pecel.foto = 'menu/x.jpg'` dan `pepes-tuna.foto = 'lain.jpg'`, jalankan `$this->seed(MenuSeeder::class)` → `nasi-pecel` tetap `menu/x.jpg`, `pepes-tuna` kembali `pepes-tuna.jpg`.
- [ ] **Step 2:** run → FAIL.
- [ ] **Step 3: Implement:** ambil menu yang ada per slug; isi `foto` dari json hanya bila menu baru atau `foto` lama tidak mengandung `/`.
- [ ] **Step 4:** `php artisan test` → semua PASS.
- [ ] **Step 5: Commit** `Keep uploaded menu photos when reseeding`.

### Task 3: Jalankan di lokal

- [ ] `php artisan storage:link`
- [ ] `php artisan menu:import-foto resources/images/pawon` → 39 menu diperbarui (37 file, Mendoan & Bakwan ×2), tanpa peringatan slug.
- [ ] Pindahkan 47 foto baru yang belum di-track git (bukan `IMG_`-nya saja — semuanya, termasuk `IMG_...`) ke `~/Documents/foto-pawon`; `git status` tidak lagi menampilkan foto di `resources/images/pawon`.
- [ ] Buka halaman Menu di browser: kartu-kartu tadi menampilkan foto baru, tidak ada 404 gambar.
