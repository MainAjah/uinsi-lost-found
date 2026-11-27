# Akun Demo

Akun demo hanya untuk pengembangan dan presentasi. **Jangan memakai akun ini di produksi.**

## Daftar akun

| Peran | Email | Nama default |
|---|---|---|
| Admin | `admin.demo@example.test` | Admin Demo Kelompok 2 |
| Pengguna A | `user.a@example.test` | Pengguna Demo A |
| Pengguna B | `user.b@example.test` | Pengguna Demo B |

## Password

Password **tidak ditulis di repository**. Sumbernya ada di `.env` lokal:

```dotenv
DEMO_ADMIN_PASSWORD="<password-admin>"
DEMO_USER_PASSWORD="<password-user>"
```

Jika variabel tersebut kosong saat seeder dijalankan, seeder membuat password acak dan menampilkannya **sekali** di terminal. Catat password itu, lalu isi `.env` agar konsisten saat seeder dijalankan ulang.

## Membuat / menyegarkan akun

```bash
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=DemoUserSeeder
```

Atau jalankan seluruh seeder:

```bash
php artisan migrate:fresh --seed
```

> `migrate:fresh` menghapus seluruh data. Jangan jalankan di database yang berisi data penting.

## Aturan keamanan

- `.env` tidak boleh di-commit. File ini sudah masuk `.gitignore`.
- Jangan memakai password pribadi atau password produksi untuk akun demo.
- Jangan menampilkan password di slide presentasi atau rekaman layar.
- Setelah demo selesai, nonaktifkan atau hapus akun demo jika aplikasi dipakai lebih lanjut.
