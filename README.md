# UINSI Lost & Found

Sistem informasi pencatatan barang hilang dan barang ditemukan di lingkungan UIN Sultan Aji Muhammad Idris Samarinda (UINSI).

**Kelompok 2 — Manajemen Proyek Sistem Informasi**

> Status: **Tahap 1 selesai** (inisialisasi project). Belum ada fitur bisnis.
> Tahap berikutnya: koneksi database MySQL dan fondasi autentikasi.

---

## Kebutuhan perangkat

| Perangkat | Versi yang dipakai | Keterangan |
|---|---|---|
| PHP | 8.5.5 (minimal 8.3) | Ekstensi wajib: `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `zip` |
| Composer | 2.9.7 | Manajemen dependensi PHP |
| Node.js | 26.13.0 | Build aset frontend (Tailwind/Vite) |
| npm | 12.2.2 | — |
| MySQL / MariaDB | 8.x / 10.4+ | Diperlukan mulai Tahap 2 |
| Git | 2.51.1 | Version control |

Framework: **Laravel 13.43** dengan Blade + Tailwind CSS.

---

## Instalasi

```bash
# 1. Masuk ke folder project
cd uinsi-lost-found

# 2. Pasang dependensi PHP
composer install

# 3. Siapkan file environment
copy .env.example .env        # Windows
# cp .env.example .env        # Linux/macOS

# 4. Buat application key
php artisan key:generate

# 5. Jalankan migration
php artisan migrate

# 6. Pasang dan build aset frontend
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

- **Database**: saat ini memakai **SQLite** (`database/database.sqlite`) agar project langsung dapat dijalankan. Koneksi MySQL/MariaDB sudah disiapkan (dikomentari) di `.env.example` dan akan diaktifkan pada Tahap 2 dengan database `uinsi_lost_found`.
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
