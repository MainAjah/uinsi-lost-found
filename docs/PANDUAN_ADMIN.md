# Panduan Admin

Panduan singkat untuk pengelola (admin) UINSI Lost & Found. Semua aksi admin
diperiksa di server; menyembunyikan menu di browser tidak cukup untuk membatasi akses.

## 1. Masuk sebagai admin

1. Buka `/login`.
2. Gunakan akun admin demo (lihat `docs/AKUN_DEMO.md`) atau akun admin yang diberikan pengelola.
3. Setelah masuk, menu **Admin** muncul di navigasi. Buka `/admin`.

Pengguna biasa yang membuka `/admin` akan mendapat **403**, bukan halaman kosong.

## 2. Dashboard admin

Halaman `/admin` menampilkan:

- jumlah laporan berstatus **Menunggu Review**;
- jumlah klaim aktif (**Diajukan** + **Sedang Ditinjau**);
- lima laporan terbaru yang menunggu review.

Gunakan angka ini untuk menentukan prioritas harian.

## 3. Moderasi laporan

Menu **Admin → Laporan**. Filter tersedia: Menunggu Review, Dipublikasikan,
Ditolak, dan Semua.

### Menyetujui laporan

1. Buka detail laporan.
2. Periksa judul, deskripsi, kategori, lokasi, tanggal, foto, dan **detail privat**.
3. Klik **Setujui / Publikasikan**.
4. Laporan berubah menjadi **Dipublikasikan**, tampil di halaman publik, dan
   pelapor menerima notifikasi.

### Menolak laporan

1. Buka detail laporan → **Tolak**.
2. Isi alasan penolakan (wajib, maksimal 1000 karakter).
3. Alasan hanya terlihat oleh pelapor dan admin, tidak tampil di halaman publik.

### Menandai barang sudah dikembalikan

1. Laporan harus berjenis **Barang Ditemukan** dan berstatus **Dipublikasikan**.
2. Harus sudah ada **klaim yang disetujui** pada laporan tersebut.
3. Buka detail laporan → **Tandai Sudah Dikembalikan**.
4. Status laporan menjadi **Sudah Dikembalikan**; pelapor dan pengklaim menerima notifikasi.

> Laporan berstatus selain **Menunggu Review** tidak dapat disetujui/ditolak lagi.
> Ini mencegah moderasi ganda dan menjaga jejak audit.

## 4. Moderasi klaim

Menu **Admin → Klaim**. Filter: Aktif, Perlu Info, Disetujui, Ditolak, Semua.

Alur yang disarankan:

1. **Diajukan** → buka detail, baca alasan dan bukti kepemilikan.
2. Klik **Tandai Sedang Ditinjau** bila sedang diperiksa.
3. Bila bukti kurang, klik **Minta Informasi Tambahan** dan tulis catatan yang jelas.
   Pengguna dapat memperbarui klaim; status kembali ke **Sedang Ditinjau**.
4. Bila cocok, klik **Setujui**. Bila tidak, klik **Tolak** dengan alasan wajib.

Aturan penting:

- Hanya klaim berstatus **Diajukan** atau **Sedang Ditinjau** yang dapat dimoderasi.
- Satu laporan hanya boleh memiliki **satu klaim disetujui**.
- Saat satu klaim disetujui, klaim lain pada laporan yang sama **otomatis ditolak**
  dengan catatan sistem, dan pengklaim lain menerima notifikasi.
- Klaim hanya dapat disetujui selama laporan masih **Dipublikasikan**.

> Bukti klaim (`ownership_evidence`, berkas bukti, `admin_note`) bersifat privat.
> Jangan menyalinnya ke halaman publik, tangkapan layar, atau grup chat.

## 5. Kategori

Menu **Admin → Kategori**:

- tambah kategori (nama wajib, unik, maksimal 100 karakter);
- ubah nama/deskripsi dan aktif/nonaktifkan kategori;
- hapus kategori **hanya jika belum dipakai laporan** (termasuk laporan yang sudah dihapus lunak).

Jika kategori masih dipakai, nonaktifkan saja. Kategori nonaktif tidak muncul
sebagai pilihan pada form laporan baru, tetapi laporan lama tetap valid.

## 6. Jejak audit

Setiap aksi admin (setujui/tolak laporan, moderasi klaim, perubahan kategori)
dicatat di `admin_activity_logs` dan ditampilkan pada halaman detail entitas terkait.
Log bersifat **append-only**: tidak ada fitur edit/hapus dari antarmuka.

## 7. Notifikasi

Admin tidak menerima notifikasi in-app; notifikasi ditujukan kepada pengguna.
Pastikan setiap keputusan moderasi disertai catatan/alasan yang jelas karena
alasan tersebut dikirim ke pengguna.

## 8. Checklist keamanan admin

- Jangan memakai akun admin demo di produksi.
- Jangan membagikan password admin lewat chat atau repositori.
- Selalu keluar setelah memakai komputer bersama.
- Periksa kembali detail privat sebelum mempublikasikan laporan: jangan sampai
  nomor seri, isi dompet, atau identitas sensitif masuk ke deskripsi publik.
- Laporkan ke pengelola bila menemukan data yang tampak tidak semestinya.
