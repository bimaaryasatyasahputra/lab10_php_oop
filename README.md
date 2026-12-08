# Praktikum 11 - Autentikasi dan Manajemen Sesi PHP

## Deskripsi
Project ini merupakan pengembangan aplikasi CRUD Data Barang dari Praktikum 10 dengan menambahkan fitur autentikasi dan manajemen sesi menggunakan PHP dan MySQL.

## Teknologi
- PHP
- MySQL
- HTML
- CSS
- XAMPP

## Instalasi
1. Salin folder `lab10_php_oop` ke dalam folder `htdocs`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka phpMyAdmin.
4. Pastikan database `latihan1` sudah tersedia dan tabel `users` sudah dibuat.
5. Sesuaikan konfigurasi database pada file `config.php`.
6. Buka aplikasi melalui browser:

`http://localhost/lab10_php_oop/`

## Struktur Folder
```text
lab10_php_oop/
├── assets/
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php
├── config.php
├── database.sql
├── gambar/
├── helpers/
├── module/
│   ├── artikel/
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/
│   │   └── index.php
│   ├── admin/
│   │   └── kelola.php
│   └── user/
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── .htaccess
├── index.php
└── README.md
```

## Fitur
- CRUD Data Barang.
- Upload dan ubah gambar barang.
- Registrasi akun pengguna.
- Validasi nama, email, dan password.
- Penyimpanan password menggunakan password hashing.
- Login dan logout.
- Manajemen sesi menggunakan PHP Session.
- Proteksi halaman yang memerlukan login.
- Pembatasan akses berdasarkan role pengguna.
- Dashboard pengguna.
- Halaman khusus admin.
- Routing menggunakan front controller.
- Penanganan halaman 404.

## Pengujian
Pengujian dilakukan dengan mencoba:
1. Registrasi akun baru.
2. Validasi form registrasi.
3. Registrasi menggunakan email yang sudah terdaftar.
4. Memeriksa password yang tersimpan dalam bentuk hash.
5. Login menggunakan password yang salah.
6. Login menggunakan akun yang benar.
7. Mengakses dashboard setelah login.
8. Mengakses halaman yang dilindungi tanpa login.
9. Mengakses halaman admin menggunakan role user.
10. Logout dan memastikan sesi berakhir.
11. Mengakses halaman yang tidak tersedia untuk menguji 404.
12. Memastikan fitur CRUD Data Barang tetap berjalan.

## Database
Nama database: `latihan1`

Tabel autentikasi: `users`

Tabel `users` menyimpan data id, nama, email, password_hash, dan role.

Konfigurasi database dapat diubah melalui file `config.php` sesuai pengaturan MySQL yang digunakan.

## Kesimpulan
Praktikum ini mengembangkan aplikasi Praktikum 10 dengan menambahkan autentikasi dan manajemen sesi. Fitur registrasi, login, logout, dashboard, serta pembatasan akses berdasarkan role membuat aplikasi lebih terstruktur dan memiliki pengaturan hak akses pengguna.

## Kendala dan Solusi
1. Kendala: Pengguna belum bisa mengakses halaman dashboard tanpa login.  
   Solusi: Menambahkan pemeriksaan sesi menggunakan class Auth.

2. Kendala: Pengguna dengan role user dapat mencoba membuka halaman admin.  
   Solusi: Menambahkan pemeriksaan role menggunakan method requireRole().
