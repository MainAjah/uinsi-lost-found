# UINSI Lost & Found

Sistem informasi pencatatan barang hilang dan barang ditemukan di lingkungan UIN Sultan Aji Muhammad Idris Samarinda (UINSI).

**Kelompok 2 — Manajemen Proyek Sistem Informasi**

> Status: **Tahap 2 selesai** (database MySQL + fondasi autentikasi). Belum ada modul laporan.
> Tahap berikutnya: role pengguna/admin, middleware, layout, dan navigasi.

---

## Fitur yang sudah tersedia

- Registrasi akun (nama, email, password) — tanpa verifikasi email (sesuai D-02).
- Login dan logout.
- Halaman dashboard privat yang hanya bisa diakses setelah login.
- Ubah profil dan ubah password.
- Lupa password / reset password lewat email.
- Semua input divalidasi di sisi server; password di-hash dengan bcrypt.

---

## Kebutuhan perangkat

| Perangkat | Versi yang dipakai | Keterangan |
|---|---|---|
| PHP | 8.5.5 (minimal 8.3) | Ekstensi wajib: `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `zip` |
| Composer | 2.9.7 | Manajemen dependensi PHP |
| Node.js | 26.13.0 | Build aset frontend (Tailwind/Vite) |
| npm | 12.2.2 | — |
| MySQL / MariaDB | 10.4.32 (MariaDB) | Wajib. Database: `uinsi_lost_found` |
| Git | 2.51.1 | Version control |

Framework: **Laravel 13.43** dengan Blade + Tailwind CSS.

---

## Instalasi

```bash
# 1. Masuk ke folder project
cd uinsi-lost-found

# 2. Buat database (sekali saja)
#    Bisa lewat phpMyAdmin, atau dari terminal:
#    mysql -u root -e "CREATE DATABASE uinsi_lost_found CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. Pasang dependensi PHP
composer install

# 4. Siapkan file environment
copy .env.example .env        # Windows
# cp .env.example .env        # Linux/macOS

# 5. Sesuaikan DB_USERNAME dan DB_PASSWORD di .env dengan MySQL lokal

# 6. Buat application key
php artisan key:generate

# 7. Jalankan migration
php artisan migrate

# 8. Pasang dan build aset frontend
npm install
npm run build
```

## Menjalankan aplikasi

```bash
php artisan serve
```

Buka <http://127.0.0.1:8000>. Halaman awal Laravel akan tampil jika instalasi berhasil.

Untuk pengembangan frontend dengan hot reload:

```bash
composer run dev
```

## Menjalankan test

```bash
php artisan test
```

---

## Catatan konfigurasi

- **Database**: **MySQL/MariaDB** dengan database `uinsi_lost_found` (charset `utf8mb4`, collation `utf8mb4_unicode_ci`). Nilai default `.env.example` memakai `root` tanpa password untuk XAMPP; sesuaikan bila berbeda.
- **Autentikasi**: Laravel Breeze (stack Blade). Verifikasi email **tidak diaktifkan** sesuai keputusan D-02 — rute verifikasi bawaan Breeze ada tetapi tidak memblokir akses.
- **Test**: memakai SQLite in-memory (lihat `phpunit.xml`), jadi tidak mengganggu database MySQL pengembangan.
- **Timezone**: `Asia/Makassar` (dapat diubah lewat `APP_TIMEZONE`).
- **Locale**: `id` untuk antarmuka, `id_ID` untuk data faker.
- **`.env` tidak masuk Git.** Jangan pernah meng-commit kredensial, password demo, atau kunci aplikasi.

---

## Struktur yang relevan

```text
app/            Logika aplikasi (controller, model, middleware)
config/         Konfigurasi
database/       Migration, seeder, factory
resources/views Template Blade
routes/         Definisi route
tests/          Feature & unit test
```

---

## Dokumentasi proyek

Dokumen kerja berada di folder induk (`D:\Lost and Found`):

- `PANDUAN_CODING_BERTAHAP_UINSI_LOST_FOUND.md` — urutan kerja 13 tahap
- `TAHAP_0_RINGKASAN_KEBUTUHAN.md` — ringkasan kebutuhan dan alur sistem
- `KEPUTUSAN_PROYEK.md` — catatan keputusan proyek

---

## Lisensi

Kerangka aplikasi menggunakan [Laravel](https://laravel.com) (lisensi MIT). Kode aplikasi ini dibuat untuk keperluan akademik.
