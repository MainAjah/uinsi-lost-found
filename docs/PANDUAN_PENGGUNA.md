# Panduan Pengguna

Panduan singkat untuk mahasiswa/pengguna umum UINSI Lost & Found.

## 1. Membuat akun dan masuk

1. Buka halaman utama, klik **Register**.
2. Isi nama, email, dan password. Verifikasi email tidak diwajibkan.
3. Setelah mendaftar, Anda langsung masuk ke dashboard.
4. Untuk keluar, klik nama Anda di kanan atas → **Log Out**.

## 2. Melaporkan barang hilang

1. Masuk, lalu buka menu **Laporan Saya** → **Laporkan Barang Hilang**.
2. Isi:
   - judul barang,
   - kategori,
   - lokasi kejadian (pilih dari daftar; jika memilih **Lainnya**, isi keterangan lokasi),
   - tanggal kejadian (tidak boleh tanggal masa depan),
   - deskripsi publik,
   - **ciri khusus / detail privat** (opsional).
3. Foto bersifat opsional: JPG, PNG, atau WebP, maksimal 2 MB.
4. Simpan. Laporan berstatus **Menunggu Review** dan **belum tampil di halaman publik**.

> Detail privat hanya terlihat oleh Anda dan admin. Jangan menulis nomor seri, isi dompet, atau ciri rahasia di deskripsi publik.

## 3. Melaporkan barang ditemukan

Alurnya sama, tetapi pilih **Laporkan Barang Ditemukan**. Setelah admin mempublikasikan, barang tampil di papan publik. Jika merasa barang itu milik Anda, datang ke pusat pengumpulan barang dan jelaskan detail serta kronologinya.

## 4. Status laporan

| Status | Arti |
|---|---|
| **Menunggu Review** | Menunggu pemeriksaan admin; belum tampil publik. |
| **Dipublikasikan** | Tampil di daftar publik dan dapat dicari. |
| **Ditolak** | Tidak dipublikasikan; alasan penolakan terlihat oleh Anda. |
| **Sudah Dikembalikan** | Barang sudah diserahkan kepada pemilik yang sah. |
| **Ditutup** | Laporan tidak lagi aktif. |

Anda hanya dapat mengubah atau menghapus laporan selama statusnya masih **Menunggu Review**.

## 5. Mencari laporan

Buka **Laporan** (halaman publik). Anda dapat:

- mencari kata kunci pada judul, deskripsi, atau keterangan lokasi;
- memfilter jenis (hilang/ditemukan), kategori, lokasi, dan rentang tanggal;
- berpindah halaman dengan pagination.

Data privat dan identitas pelapor tidak pernah ditampilkan di halaman publik.

## 6. Mengambil barang ditemukan

1. Buka detail laporan **barang ditemukan** yang berstatus **Dipublikasikan**.
2. Klik foto barang untuk melihat petunjuk pengambilan.
3. Datang ke pusat pengumpulan barang dan jelaskan detail serta kronologi barang tersebut kepada admin.

Barang hanya diserahkan setelah admin memverifikasi bahwa Anda benar pemiliknya.

## 7. Notifikasi

Menu **Notifikasi** menampilkan pemberitahuan ketika:

- laporan Anda dipublikasikan atau ditolak;
- barang sudah dikembalikan.

Klik notifikasi untuk menandainya sudah dibaca, atau gunakan **Tandai Semua Dibaca**.

## 8. Profil dan keamanan

- Ubah nama/email melalui menu **Profil**.
- Ubah password melalui bagian keamanan di halaman profil.
- Jangan bagikan password kepada orang lain.
- Untuk menghapus akun, gunakan tombol hapus akun dan masukkan password Anda.

## 9. Pertanyaan umum

**Foto tidak tampil?**
Pastikan admin sudah menjalankan `php artisan storage:link` di server.

**Laporan saya belum muncul di halaman publik?**
Laporan harus disetujui admin terlebih dahulu.

**Saya tidak bisa mengedit laporan?**
Laporan yang sudah dipublikasikan tidak dapat diubah agar tidak melewati moderasi.

**Bagaimana cara mengambil barang saya?**
Datang ke pusat pengumpulan barang dan jelaskan detail serta kronologi barang kepada admin.
