# UINSI Lost & Found

Sistem informasi pencatatan barang hilang dan barang ditemukan di lingkungan UIN Sultan Aji Muhammad Idris Samarinda (UINSI).

**Kelompok 2 — Manajemen Proyek Sistem Informasi**

> Status: modul laporan, pencarian, klaim, notifikasi, dan area admin sudah tersedia.
> Tahap 11 (audit keamanan dan stabilisasi) sedang berjalan — lihat `TAHAP_11_AUDIT_KEAMANAN.md` di folder induk.

---

## Fitur yang sudah tersedia

- Registrasi akun (nama, email, password) — tanpa verifikasi email (sesuai D-02).
- Login dan logout.
- Halaman dashboard privat yang hanya bisa diakses setelah login.
- Ubah profil dan ubah password.
- Lupa password / reset password lewat email.
- Semua input divalidasi di sisi server; password di-hash dengan bcrypt.
- **Role `user` dan `admin`** dengan pemeriksaan otorisasi di backend.
- Area admin (`/admin`) yang hanya dapat dibuka admin; pengguna biasa mendapat 403.
- Navigasi publik, navigasi pengguna, dan menu Admin yang muncul hanya untuk admin.
- **Struktur data inti**: kategori, lokasi, laporan barang, klaim, notifikasi, dan log aktivitas admin.

## Struktur data

| Tabel | Isi | Catatan privasi |
|---|---|---|
| `users` | Akun + `role` (`user`/`admin`) | — |
| `categories` | Kategori barang, `is_active` | — |
| `locations` | Master lokasi kampus, `is_active` | — |
| `item_reports` | Laporan hilang/temuan | `private_details`, `rejection_reason` **disembunyikan dari serialisasi** |
| `claims` | Klaim kepemilikan | `ownership_evidence`, `evidence_file_path`, `admin_note` **disembunyikan** |
| `notifications` | Notifikasi in-app | hanya milik satu pengguna |
| `admin_activity_logs` | Jejak aksi admin | append-only (tanpa `updated_at`) |

Aturan yang dijaga di level model:

- `status` laporan dan klaim **tidak fillable** — status hanya berubah lewat aksi admin, bukan dari input form.
- `user_id` laporan dan `claimant_id` klaim **tidak fillable** — selalu diambil dari pengguna yang login.
- Satu pengguna hanya boleh punya satu klaim per laporan (unique index).
- Kategori/lokasi tidak dapat dihapus selama masih dipakai laporan (`restrictOnDelete`).
- Laporan memakai soft delete agar jejak audit tidak hilang.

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

# 8. Buat tautan folder upload publik (foto laporan)
php artisan storage:link

# 9. Pasang dan build aset frontend
npm install
npm run build
```

> Tanpa `php artisan storage:link`, foto laporan tersimpan tetapi tidak tampil
> di halaman publik maupun dashboard.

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

## Akun admin demo

Tambahkan variabel berikut ke `.env` (lokal, tidak di-commit):

```dotenv
DEMO_ADMIN_NAME="Admin Demo Kelompok 2"
DEMO_ADMIN_EMAIL=admin.demo@example.test
DEMO_ADMIN_PASSWORD="<password-pilihan-anda>"
```

Lalu jalankan seeder:

```bash
php artisan db:seed
```

Seeder membuat: 1 akun admin, 2 akun pengguna demo, 7 kategori awal, dan 8 lokasi awal.
Daftar lokasi masih usulan umum dan perlu disesuaikan dengan kondisi kampus (lihat D-03).

Jika `DEMO_ADMIN_PASSWORD` atau `DEMO_USER_PASSWORD` kosong, seeder membuat password acak dan menampilkannya **sekali** di terminal. Jangan memakai password pribadi atau password produksi.

## Peran pengguna

| Peran | Akses |
|---|---|
| `user` | Dashboard, profil, dan (pada tahap berikutnya) laporan serta klaim miliknya |
| `admin` | Semua akses pengguna + area `/admin` |

Peran diperiksa di backend lewat middleware `admin`. Menyembunyikan menu saja tidak dianggap cukup.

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
- `TAHAP_11_AUDIT_KEAMANAN.md` — matriks uji, temuan, dan risiko Tahap 11
- `KEPUTUSAN_PROYEK.md` — catatan keputusan proyek

---

## Lisensi

Kerangka aplikasi menggunakan [Laravel](https://laravel.com) (lisensi MIT). Kode aplikasi ini dibuat untuk keperluan akademik.
