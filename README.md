# UINSI Lost & Found

Sistem informasi pencatatan **barang hilang** dan **barang ditemukan** di lingkungan
UIN Sultan Aji Muhammad Idris Samarinda (UINSI).

**Kelompok 2 — Manajemen Proyek Sistem Informasi**

Aplikasi web Laravel + Blade + Tailwind CSS untuk:
melaporkan barang, moderasi admin, pencarian publik, klaim kepemilikan,
notifikasi in-app, dan pencatatan serah terima barang.

> Status: seluruh tahap 0–12 selesai untuk keperluan akademik/demo.
> Aplikasi ini **belum** dideploy ke produksi dan belum melalui pengujian beban.

---

## Daftar isi

- [Fitur](#fitur)
- [Kebutuhan perangkat](#kebutuhan-perangkat)
- [Instalasi dari nol](#instalasi-dari-nol)
- [Menjalankan aplikasi](#menjalankan-aplikasi)
- [Data demo dan akun demo](#data-demo-dan-akun-demo)
- [Menjalankan test](#menjalankan-test)
- [Backup dan restore](#backup-dan-restore)
- [Keamanan dan privasi data](#keamanan-dan-privasi-data)
- [Struktur proyek](#struktur-proyek)
- [Dokumentasi](#dokumentasi)
- [Batasan yang diketahui](#batasan-yang-diketahui)

---

## Fitur

### Publik (tanpa login)

- Beranda dengan ringkasan dan laporan terbaru.
- Daftar laporan hilang/temuan yang sudah dipublikasikan.
- Pencarian kata kunci dan filter jenis, kategori, lokasi, serta rentang tanggal.
- Detail laporan dengan foto.
- Registrasi, login, lupa/reset password.

### Pengguna (login)

- Dashboard privat.
- Membuat, melihat, mengubah, dan menghapus laporan **selama masih Menunggu Review**.
- Foto laporan (JPG/PNG/WebP, maksimal 2 MB) dengan pembersihan metadata EXIF.
- Detail privat laporan yang hanya terlihat pelapor dan admin.
- Mengajukan klaim kepemilikan pada laporan barang ditemukan.
- Melampirkan bukti klaim (JPG/PNG/WebP/PDF, maksimal 2 MB) pada penyimpanan privat.
- Memantau status klaim dan memperbarui klaim saat diminta informasi tambahan.
- Notifikasi in-app (laporan dimoderasi, klaim ditinjau/disetujui/ditolak, serah terima).
- Ubah profil, ubah password, dan hapus akun.

### Admin

- Dashboard jumlah laporan menunggu review dan klaim aktif.
- Moderasi laporan: setujui/publikasikan, tolak dengan alasan, tandai sudah dikembalikan.
- Moderasi klaim: sedang ditinjau, minta informasi tambahan, setujui, tolak.
- Penolakan otomatis klaim lain saat satu klaim disetujui.
- Pengelolaan kategori (tambah/ubah/nonaktifkan/hapus bila tidak dipakai).
- Jejak audit aksi admin yang bersifat append-only.

### Aturan yang dijaga di backend

- `status` laporan/klaim **tidak fillable** — hanya berubah lewat aksi admin.
- `user_id` laporan dan `claimant_id` klaim **tidak fillable** — diambil dari sesi login.
- `private_details`, `ownership_evidence`, `admin_note`, dan berkas bukti **tidak pernah**
  dikirim ke halaman publik.
- Satu pengguna hanya boleh punya satu klaim per laporan (unique index).
- Satu laporan hanya boleh punya satu klaim disetujui.
- Moderasi memakai transaksi + `lockForUpdate` + pemeriksaan ulang status.
- Kategori/lokasi tidak dapat dihapus selama masih dipakai laporan.

---

## Kebutuhan perangkat

| Perangkat | Versi yang dipakai | Keterangan |
|---|---|---|
| PHP | 8.5.5 (minimal 8.3) | Ekstensi: `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `zip` |
| Composer | 2.9.7 | Dependensi PHP |
| Node.js | 26.13.0 (minimal 20) | Build aset frontend |
| npm | 12.2.2 | — |
| MySQL / MariaDB | MariaDB 10.4.32 | Database utama |
| Git | 2.51.1 | Version control |

Framework: **Laravel 13** dengan Blade + Tailwind CSS (Vite).

Ekstensi `gd`/`imagick` **tidak wajib**. Metadata EXIF dibersihkan secara manual
oleh aplikasi saat upload.

---

## Instalasi dari nol

Perintah di bawah memakai contoh Windows/PowerShell. Padanan Linux/macOS ada di komentar.

### 1. Clone dan masuk folder

```powershell
git clone <url-repositori> uinsi-lost-found
cd uinsi-lost-found
```

### 2. Siapkan database

Buat database kosong (sekali saja):

```sql
CREATE DATABASE uinsi_lost_found
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Bisa lewat phpMyAdmin, atau dari terminal:

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -h 127.0.0.1 -P 3306 -u root `
  -e "CREATE DATABASE uinsi_lost_found CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 3. Pasang dependensi PHP

```powershell
composer install
```

### 4. Siapkan `.env`

```powershell
Copy-Item .env.example .env      # Linux/macOS: cp .env.example .env
```

Sesuaikan bagian database:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uinsi_lost_found
DB_USERNAME=root
DB_PASSWORD=
```

Nilai default cocok untuk XAMPP (root tanpa password). Ganti bila konfigurasi
MySQL Anda berbeda.

### 5. Buat application key

```powershell
php artisan key:generate
```

### 6. Jalankan migration dan seeder

```powershell
php artisan migrate
php artisan db:seed
```

Seeder membuat:

- 1 akun admin demo;
- 2 akun pengguna demo;
- 7 kategori awal;
- 8 lokasi kampus awal;
- 7 laporan fiktif berlabel `[DEMO]`, 3 klaim, 5 notifikasi, dan 3 log audit.

Ingin mulai bersih? Gunakan `php artisan migrate:fresh --seed`.
**Perintah ini menghapus seluruh data** — jangan dipakai pada database berisi data penting.

### 7. Buat tautan folder upload

```powershell
php artisan storage:link
```

Tanpa langkah ini, foto laporan tersimpan tetapi **tidak tampil** di halaman publik
maupun dashboard.

### 8. Pasang dan build aset frontend

```powershell
npm install
npm run build
```

Untuk pengembangan dengan hot reload, gunakan `npm run dev` (biarkan berjalan)
dan `php artisan serve` di terminal terpisah.

### 9. (Opsional) Isi password akun demo

Tambahkan ke `.env` **sebelum** menjalankan seeder agar password konsisten:

```dotenv
DEMO_ADMIN_PASSWORD="<password-pilihan-anda>"
DEMO_USER_PASSWORD="<password-pilihan-anda>"
```

Jika dibiarkan kosong, seeder membuat password acak dan menampilkannya **sekali**
di terminal. Detail akun: [`docs/AKUN_DEMO.md`](docs/AKUN_DEMO.md).

### Ringkasan perintah

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

---

## Menjalankan aplikasi

```powershell
php artisan serve
```

Buka <http://127.0.0.1:8000>.

Alamat penting:

| Halaman | URL |
|---|---|
| Beranda | `/` |
| Daftar laporan publik | `/laporan` |
| Login | `/login` |
| Registrasi | `/register` |
| Dashboard pengguna | `/dashboard` |
| Klaim saya | `/claims` |
| Notifikasi | `/notifications` |
| Area admin | `/admin` |

---

## Data demo dan akun demo

Semua data demo bersifat **fiktif** dan judulnya diberi awalan `[DEMO]`.
Seeder demo otomatis **dilewati** bila `APP_ENV=production`.

- Akun demo: [`docs/AKUN_DEMO.md`](docs/AKUN_DEMO.md)
- Skenario presentasi: [`docs/SKENARIO_DEMO.md`](docs/SKENARIO_DEMO.md)
- Panduan pengguna: [`docs/PANDUAN_PENGGUNA.md`](docs/PANDUAN_PENGGUNA.md)
- Panduan admin: [`docs/PANDUAN_ADMIN.md`](docs/PANDUAN_ADMIN.md)

Password demo **tidak disimpan di repositori**. Sumbernya hanya `.env` lokal.

---

## Menjalankan test

```powershell
php artisan test
```

Test memakai SQLite in-memory (lihat `phpunit.xml`), sehingga tidak mengganggu
database MySQL pengembangan.

Untuk menjalankan test terhadap MySQL, buat database uji terpisah lalu jalankan
PHPUnit dengan konfigurasi sementara yang menunjuk ke database tersebut.
Jangan arahkan test ke database pengembangan.

---

## Backup dan restore

Panduan lengkap: [`docs/BACKUP_RESTORE.md`](docs/BACKUP_RESTORE.md).

Ringkasnya, yang perlu dicadangkan:

1. **Database** — `mysqldump` ke folder `backups/` (sudah di-`.gitignore`).
2. **Berkas upload** — `storage/app/public` (foto laporan) dan
   `storage/app/private` (bukti klaim).
3. **`.env`** — disimpan terpisah dan aman, tidak di-commit.

Contoh backup database (Windows/XAMPP):

```powershell
New-Item -ItemType Directory -Force backups | Out-Null
& "C:\xampp\mysql\bin\mysqldump.exe" `
  -h 127.0.0.1 -P 3306 -u root --single-transaction --routines --triggers `
  uinsi_lost_found > "backups\uinsi_lost_found_$(Get-Date -Format yyyyMMdd_HHmmss).sql"
```

Contoh backup upload:

```powershell
Compress-Archive -Path storage\app\public, storage\app\private `
  -DestinationPath "backups\uploads_$(Get-Date -Format yyyyMMdd_HHmmss).zip" -Force
```

Restore, verifikasi, dan penjadwalan dijelaskan di dokumen tersebut.

---

## Keamanan dan privasi data

- `.env` tidak masuk Git. Jangan pernah meng-commit kredensial, password demo,
  application key, atau dump database.
- Password di-hash dengan bcrypt.
- Semua input divalidasi di server; otorisasi diperiksa di backend, bukan hanya
  dengan menyembunyikan menu.
- Bukti klaim disimpan di disk privat dan disajikan dengan header `nosniff` serta
  `Content-Disposition` yang sesuai.
- Foto publik dibersihkan dari metadata EXIF.
- Log aktivitas admin tidak dapat diubah dari antarmuka.
- Sebelum mempublikasikan laporan, admin wajib memeriksa agar detail privat tidak
  masuk ke deskripsi publik.

Temuan audit dan risiko yang masih terbuka: lihat `TAHAP_11_AUDIT_KEAMANAN.md`
di folder induk proyek.

---

## Struktur proyek

```text
app/
  Enums/                  Status laporan/klaim, jenis laporan, peran
  Http/Controllers/       Controller publik, pengguna, dan admin
  Http/Middleware/        Middleware `admin`
  Models/                 Model Eloquent + aturan fillable/casts
  Services/               Pembersihan metadata gambar, dsb.
database/
  migrations/             Skema database
  seeders/                Akun demo, referensi, dan data demo berlabel
  factories/              Factory untuk test
docs/                     Panduan pengguna, admin, demo, backup
resources/
  views/                  Template Blade
  css/, js/               Sumber aset Tailwind/Vite
routes/
  web.php                 Rute publik, pengguna, dan admin
  auth.php                Rute autentikasi Breeze
tests/
  Feature/, Unit/         Test otomatis
```

---

## Dokumentasi

### Di dalam repositori (`docs/`)

| Dokumen | Isi |
|---|---|
| [`docs/AKUN_DEMO.md`](docs/AKUN_DEMO.md) | Akun demo dan aturan keamanannya |
| [`docs/PANDUAN_PENGGUNA.md`](docs/PANDUAN_PENGGUNA.md) | Panduan pengguna umum |
| [`docs/PANDUAN_ADMIN.md`](docs/PANDUAN_ADMIN.md) | Panduan moderator/admin |
| [`docs/SKENARIO_DEMO.md`](docs/SKENARIO_DEMO.md) | Alur presentasi 10–15 menit |
| [`docs/BACKUP_RESTORE.md`](docs/BACKUP_RESTORE.md) | Backup dan restore database/upload |

### Di folder induk proyek

- `PANDUAN_CODING_BERTAHAP_UINSI_LOST_FOUND.md` — urutan kerja 13 tahap.
- `TAHAP_0_RINGKASAN_KEBUTUHAN.md` — kebutuhan, aktor, alur, dan ERD.
- `TAHAP_11_AUDIT_KEAMANAN.md` — matriks uji, temuan, dan risiko.
- `TAHAP_11_UAT.md` — skenario UAT.
- `KEPUTUSAN_PROYEK.md` — catatan keputusan proyek.

---

## Batasan yang diketahui

- Belum dideploy ke produksi; konfigurasi masih untuk pengembangan lokal.
- Belum ada rate limiting khusus pada pembuatan laporan/klaim.
- Belum ada header keamanan global (CSP/HSTS) di seluruh halaman.
- Penghapusan akun belum membersihkan foto yatim secara otomatis.
- Foto laporan yang di-soft-delete masih tersimpan di disk.
- Verifikasi email tidak diaktifkan (keputusan D-02).
- Data lokasi masih usulan umum dan perlu disesuaikan dengan kondisi kampus.

---

## Lisensi

Kerangka aplikasi menggunakan [Laravel](https://laravel.com) (lisensi MIT).
Kode aplikasi ini dibuat untuk keperluan akademik.
