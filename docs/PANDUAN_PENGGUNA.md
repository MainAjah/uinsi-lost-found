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

Alurnya sama, tetapi pilih **Laporkan Barang Ditemukan**. Setelah admin mempublikasikan, pengguna lain dapat mengajukan klaim kepemilikan.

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

## 6. Mengajukan klaim

1. Buka detail laporan **barang ditemukan** yang berstatus **Dipublikasikan**.
2. Klik **Ajukan Klaim Kepemilikan**.
3. Isi alasan klaim dan ciri khusus/bukti kepemilikan.
4. Lampirkan berkas bukti jika ada: JPG, PNG, WebP, atau PDF, maksimal 2 MB.
5. Kirim. Klaim berstatus **Diajukan**.

Aturan:

- Anda tidak dapat mengklaim laporan milik sendiri.
- Satu pengguna hanya boleh memiliki satu klaim per laporan.
- Klaim hanya untuk laporan barang **ditemukan** yang masih **Dipublikasikan**.
- Bukti klaim bersifat privat: hanya Anda dan admin yang dapat melihatnya.

## 7. Memantau klaim

Buka menu **Klaim Saya**. Status klaim:

| Status | Arti |
|---|---|
| **Diajukan** | Menunggu ditinjau admin. |
| **Sedang Ditinjau** | Admin sedang memeriksa. |
| **Perlu Informasi Tambahan** | Admin meminta bukti/keterangan tambahan. Anda dapat mengedit klaim. |
| **Disetujui** | Klaim diterima; koordinasikan serah terima dengan admin. |
| **Ditolak** | Klaim tidak diterima; alasan terlihat di detail klaim. |

Jika status **Perlu Informasi Tambahan**, buka detail klaim → **Ubah Klaim**, perbarui alasan/bukti, lalu simpan. Status kembali menjadi **Sedang Ditinjau**.

> Klaim disetujui **bukan** berarti barang sudah diserahkan. Status laporan baru berubah menjadi **Sudah Dikembalikan** setelah admin mengonfirmasi serah terima.

## 8. Notifikasi

Menu **Notifikasi** menampilkan pemberitahuan ketika:

- laporan Anda dipublikasikan atau ditolak;
- klaim Anda ditinjau, memerlukan informasi tambahan, disetujui, atau ditolak;
- barang sudah dikembalikan.

Klik notifikasi untuk menandainya sudah dibaca, atau gunakan **Tandai Semua Dibaca**.

## 9. Profil dan keamanan

- Ubah nama/email melalui menu **Profil**.
- Ubah password melalui bagian keamanan di halaman profil.
- Jangan bagikan password atau tautan bukti klaim kepada orang lain.
- Untuk menghapus akun, gunakan tombol hapus akun dan masukkan password Anda.

## 10. Pertanyaan umum

**Foto tidak tampil?**
Pastikan admin sudah menjalankan `php artisan storage:link` di server.

**Laporan saya belum muncul di halaman publik?**
Laporan harus disetujui admin terlebih dahulu.

**Saya tidak bisa mengedit laporan?**
Laporan yang sudah dipublikasikan tidak dapat diubah agar tidak melewati moderasi.

**Saya tidak bisa mengklaim?**
Pastikan laporan berjenis **ditemukan**, berstatus **Dipublikasikan**, bukan milik Anda, dan Anda belum pernah mengklaim laporan tersebut.
