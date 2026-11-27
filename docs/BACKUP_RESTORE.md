# Backup dan Restore

Panduan mencadangkan dan memulihkan **database** serta **berkas upload** UINSI Lost & Found.

> Backup berisi data pribadi (email pengguna, detail privat laporan, bukti klaim).
> Simpan di tempat aman, jangan di-commit ke Git, dan jangan dibagikan lewat chat.

## Apa saja yang perlu dicadangkan

| Komponen | Lokasi | Isi |
|---|---|---|
| Database | MySQL/MariaDB `uinsi_lost_found` | akun, laporan, klaim, notifikasi, log |
| Foto laporan | `storage/app/public/reports/` | foto yang tampil di halaman publik |
| Bukti klaim | `storage/app/private/claim-evidence/` | berkas bukti privat |
| Konfigurasi | `.env` | kredensial; **jangan** dicadangkan ke repo |

Folder `public/storage` hanyalah symlink. Yang perlu dicadangkan adalah isi
`storage/app/public`, bukan symlink-nya.

## 1. Backup database

### Windows (XAMPP)

```powershell
cd "D:\Lost and Found\uinsi-lost-found"
New-Item -ItemType Directory -Force backups | Out-Null

& "C:\xampp\mysql\bin\mysqldump.exe" `
  -h 127.0.0.1 -P 3306 -u root `
  --default-character-set=utf8mb4 --single-transaction --routines --triggers `
  uinsi_lost_found > "backups\uinsi_lost_found_$(Get-Date -Format yyyyMMdd_HHmmss).sql"
```

Jika root memakai password, tambahkan `-p` (akan diminta memasukkan password)
atau gunakan `--password=...` (kurang aman karena tersimpan di riwayat shell).

### Linux/macOS

```bash
cd uinsi-lost-found
mkdir -p backups
mysqldump -h 127.0.0.1 -P 3306 -u root -p \
  --default-character-set=utf8mb4 --single-transaction --routines --triggers \
  uinsi_lost_found > "backups/uinsi_lost_found_$(date +%Y%m%d_%H%M%S).sql"
```

### Memeriksa hasil dump

```bash
# Windows
Get-Item backups\*.sql | Select-Object Name, Length, LastWriteTime

# Linux/macOS
ls -lh backups/*.sql
```

File yang wajar berukuran puluhan KB sampai beberapa MB dan tidak kosong.
Untuk memastikan isinya lengkap, cek baris `CREATE TABLE` dan `INSERT INTO`:

```bash
# Windows
Select-String -Path backups\uinsi_lost_found_*.sql -Pattern "CREATE TABLE" | Measure-Object

# Linux/macOS
grep -c "CREATE TABLE" backups/uinsi_lost_found_*.sql
```

## 2. Backup berkas upload

### Windows

```powershell
$stamp = Get-Date -Format yyyyMMdd_HHmmss
Compress-Archive -Path storage\app\public, storage\app\private `
  -DestinationPath "backups\uploads_$stamp.zip" -Force
```

### Linux/macOS

```bash
tar -czf "backups/uploads_$(date +%Y%m%d_%H%M%S).tar.gz" \
  storage/app/public storage/app/private
```

## 3. Restore database

> Restore **menimpa** data yang ada. Hentikan aplikasi dulu agar tidak ada
> penulisan saat proses berjalan.

```bash
php artisan down
```

### Windows

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -h 127.0.0.1 -P 3306 -u root `
  -e "DROP DATABASE IF EXISTS uinsi_lost_found; CREATE DATABASE uinsi_lost_found CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

& "C:\xampp\mysql\bin\mysql.exe" -h 127.0.0.1 -P 3306 -u root `
  --default-character-set=utf8mb4 uinsi_lost_found < "backups\uinsi_lost_found_20260101_120000.sql"
```

### Linux/macOS

```bash
mysql -h 127.0.0.1 -P 3306 -u root -p \
  -e "DROP DATABASE IF EXISTS uinsi_lost_found; CREATE DATABASE uinsi_lost_found CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

mysql -h 127.0.0.1 -P 3306 -u root -p \
  --default-character-set=utf8mb4 uinsi_lost_found < backups/uinsi_lost_found_20260101_120000.sql
```

Setelah restore:

```bash
php artisan migrate --force   # aman: hanya menjalankan migrasi yang belum ada
php artisan storage:link
php artisan config:clear
php artisan up
```

## 4. Restore berkas upload

### Windows

```powershell
Expand-Archive -Path backups\uploads_20260101_120000.zip -DestinationPath . -Force
```

### Linux/macOS

```bash
tar -xzf backups/uploads_20260101_120000.tar.gz
```

Pastikan kepemilikan folder sesuai pengguna web server (Linux):

```bash
chown -R www-data:www-data storage/app
chmod -R 775 storage/app
```

## 5. Verifikasi setelah restore

1. Buka `/laporan` — daftar laporan tampil dan pagination berjalan.
2. Buka satu detail laporan berfoto — gambar tampil (bukan ikon rusak).
3. Login sebagai pengguna demo — **Klaim Saya** dan **Notifikasi** tampil.
4. Login sebagai admin — dashboard menampilkan jumlah menunggu review.
5. Buka bukti klaim sebagai admin — berkas privat dapat diunduh.
6. Jalankan test:

   ```bash
   php artisan test
   ```

## 6. Jadwal dan retensi yang disarankan

- Backup otomatis harian saat masa pengembangan aktif.
- Simpan minimal 7 backup terakhir; hapus yang lebih lama secara manual.
- Simpan satu salinan di luar komputer pengembangan (flashdisk/cloud privat).
- Uji restore minimal sekali sebelum presentasi atau penyerahan.

Contoh penjadwalan (opsional, Linux cron):

```cron
0 2 * * * cd /var/www/uinsi-lost-found && mysqldump -u root -p'...' uinsi_lost_found | gzip > backups/db_$(date +\%Y\%m\%d).sql.gz
```

> Menyimpan password di crontab berisiko. Gunakan file `~/.my.cnf` dengan izin
> `600` atau kredensial khusus backup.

## 7. Hal yang tidak boleh dilakukan

- Jangan meng-commit folder `backups/`, file `.sql`, `.zip`, atau `.tar.gz` ke Git.
- Jangan mengunggah dump berisi data asli ke layanan publik.
- Jangan menjalankan `migrate:fresh` pada database produksi.
- Jangan menyalin `.env` ke dalam arsip yang dibagikan.
