# Skenario Presentasi / Demo

Durasi target: **10–15 menit**. Alur: registrasi/login → buat laporan → moderasi →
pencarian → klaim → verifikasi → pengembalian.

## Persiapan 10 menit sebelum presentasi

1. Pastikan MySQL/MariaDB berjalan dan database sudah dimigrasi serta di-seed.
2. Jalankan:

   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm run build
   php artisan serve
   ```

   > `migrate:fresh` menghapus seluruh data. Jangan jalankan pada database berisi data penting.

3. Buka dua jendela browser:
   - **Jendela 1 (normal)**: admin.
   - **Jendela 2 (incognito/private)**: pengguna.
4. Siapkan akun dari `docs/AKUN_DEMO.md`. Password hanya ada di `.env` lokal;
   jangan tampilkan di layar atau slide.
5. Pastikan data demo berlabel `[DEMO]` sudah ada: 7 laporan, 3 klaim, 5 notifikasi.
6. Uji sekali alur utama; jangan melakukan demo pertama kali di depan penguji.

Jika proyek dijalankan di komputer lain, ikuti `README.md` lebih dulu.

## Alur demo

### 1. Registrasi dan login (1–2 menit)

1. Di jendela pengguna, buka `/register`.
2. Daftarkan akun baru (misalnya `demo.presentasi@example.test`).
3. Tunjukkan bahwa setelah daftar pengguna langsung masuk dashboard (tanpa verifikasi email).
4. Sebutkan bahwa password di-hash dan semua input divalidasi di server.

### 2. Membuat laporan (2 menit)

1. Buka **Laporan Saya → Laporkan Barang Hilang**.
2. Isi data fiktif, misalnya:
   - judul: `[DEMO] Tas Ransel Hitam`;
   - kategori: `Dompet & Tas`;
   - lokasi: `Perpustakaan`;
   - deskripsi publik: ciri umum barang;
   - detail privat: ciri rahasia yang hanya terlihat pelapor dan admin.
3. Simpan. Tunjukkan status **Menunggu Review** dan laporan **belum tampil** di `/laporan`.
4. Jelaskan pemisahan field publik vs privat.

### 3. Moderasi oleh admin (2 menit)

1. Di jendela admin, buka `/admin`.
2. Tunjukkan angka laporan menunggu review.
3. Buka laporan baru → tunjukkan detail privat terlihat oleh admin.
4. Klik **Setujui / Publikasikan**.
5. Kembali ke jendela pengguna: laporan kini tampil di `/laporan` dan ada notifikasi baru.

Opsional: buat satu laporan lain lalu **Tolak** dengan alasan, untuk menunjukkan
alasan penolakan hanya terlihat pelapor.

### 4. Pencarian publik (1–2 menit)

1. Buka `/laporan`.
2. Cari kata kunci (misalnya `powerbank`).
3. Filter jenis **Ditemukan**, kategori, dan lokasi.
4. Tunjukkan bahwa detail privat dan identitas pelapor tidak pernah muncul.

### 5. Klaim (2 menit)

1. Buka detail laporan **barang ditemukan** milik pengguna lain
   (contoh data demo: `[DEMO] Powerbank Hitam`).
2. Klik **Ajukan Klaim Kepemilikan**.
3. Isi alasan dan ciri khusus; lampirkan bukti bila ada.
4. Kirim. Tunjukkan status **Diajukan** di **Klaim Saya**.
5. Jelaskan aturan: tidak bisa klaim laporan sendiri, satu klaim per laporan,
   bukti bersifat privat.

### 6. Verifikasi klaim (2 menit)

1. Di jendela admin, buka **Admin → Klaim**.
2. Buka klaim baru → **Tandai Sedang Ditinjau**.
3. Tunjukkan pilihan **Minta Informasi Tambahan** (isi catatan).
4. Kembali ke pengguna: status berubah dan ada notifikasi.
5. Di admin, klik **Setujui**.
6. Tunjukkan klaim lain pada laporan yang sama otomatis ditolak (jika ada).

### 7. Pengembalian (1 menit)

1. Di admin, buka detail laporan barang ditemukan.
2. Klik **Tandai Sudah Dikembalikan**.
3. Tunjukkan status laporan berubah dan kedua pihak menerima notifikasi.
4. Tutup dengan ringkasan: moderasi berlapis, data privat terlindungi, jejak audit tercatat.

## Skenario cadangan (bila waktu/teknis terbatas)

Jika koneksi atau browser bermasalah:

1. Gunakan data demo yang sudah di-seed.
2. Tunjukkan halaman publik `/laporan`, detail laporan `[DEMO]`, dan `/admin`.
3. Jelaskan alur dengan bantuan halaman yang sudah ada, tanpa membuat data baru.

## Pertanyaan yang sering muncul saat presentasi

| Pertanyaan | Jawaban singkat |
|---|---|
| Apakah data ini nyata? | Tidak. Semua data demo berlabel `[DEMO]` dan fiktif. |
| Di mana password demo? | Di `.env` lokal, tidak di-commit. Lihat `docs/AKUN_DEMO.md`. |
| Apakah detail privat bocor? | Tidak. Field privat disembunyikan dari serialisasi dan hanya untuk pemilik/admin. |
| Bagaimana mencegah klaim ganda? | Unique index per pengguna per laporan, dan satu klaim disetujui per laporan. |
| Bagaimana jika dua admin memoderasi bersamaan? | Transaksi + `lockForUpdate` + pemeriksaan ulang status. |
| Apakah bisa diakses tanpa login? | Hanya halaman publik dan autentikasi. Area pengguna dan admin wajib login. |

## Setelah demo

- Hapus akun/laporan yang dibuat saat presentasi bila aplikasi dipakai lebih lanjut.
- Nonaktifkan akun demo atau ganti password-nya.
- Jangan meng-commit `.env`, database dump, atau berkas upload berisi data pribadi.
