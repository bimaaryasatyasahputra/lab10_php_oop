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



# Praktikum 12 - Integrasi API REST, JSON, Fetch, dan AJAX

## Deskripsi
Project ini merupakan pengembangan aplikasi CRUD Data Barang dengan menambahkan integrasi API REST menggunakan PHP, MySQL, JSON, dan JavaScript Fetch API.

## Teknologi
- PHP
- MySQL
- HTML
- CSS
- JavaScript
- JSON
- Fetch API
- XAMPP

## Instalasi
1. Salin folder `lab10_php_oop` ke dalam folder `htdocs`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka phpMyAdmin.
4. Pastikan database `latihan1` sudah tersedia.
5. Pastikan tabel `users`, `data_barang`, dan `artikel` sudah dibuat.
6. Sesuaikan konfigurasi database pada file `config.php`.
7. Buka aplikasi melalui browser:

`http://localhost/lab10_php_oop/`

## Struktur Folder
```text
lab10_php_oop/
├── api/
│   └── artikel.php
├── assets/
│   ├── css/
│   └── js/
│       └── artikel-api.js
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
│   │   ├── api-demo.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   ├── dashboard/
│   ├── admin/
│   └── user/
├── template/
├── .htaccess
├── index.php
└── README.md
```

## Fitur
- CRUD Data Barang.
- Registrasi dan login pengguna.
- Manajemen sesi menggunakan PHP Session.
- Proteksi halaman berdasarkan role pengguna.
- API REST untuk data artikel.
- Mengambil data artikel menggunakan GET.
- Menambahkan artikel menggunakan POST.
- Mengirim dan menerima data dalam format JSON.
- Menampilkan artikel menggunakan JavaScript Fetch API.
- Memperbarui tampilan artikel secara dinamis.
- Validasi judul dan isi artikel.
- Penyimpanan data menggunakan prepared statement.

## Pengujian
Pengujian dilakukan dengan mencoba:
1. Mengakses endpoint API artikel.
2. Mengambil data artikel menggunakan GET.
3. Menambahkan artikel menggunakan POST.
4. Memastikan artikel berhasil disimpan ke database.
5. Menampilkan artikel pada halaman API Demo.
6. Melakukan refresh halaman untuk memastikan data tetap tersimpan.
7. Memastikan respons API berhasil ditampilkan dalam format JSON.

## Database
Nama database: `latihan1`

Tabel yang digunakan:
- `users`
- `data_barang`
- `artikel`

Tabel `artikel` menyimpan data id, judul, isi, dan created_at.

## Kesimpulan
Praktikum ini berhasil menambahkan integrasi API REST pada aplikasi menggunakan PHP, MySQL, JSON, dan Fetch API. Data artikel dapat ditambahkan dan ditampilkan secara dinamis melalui API tanpa harus memuat ulang halaman secara manual.

## Kendala dan Solusi
1. Kendala: Data artikel belum muncul pada halaman API Demo.  
   Solusi: Memeriksa endpoint API dan memastikan proses Fetch API berjalan dengan benar.

2. Kendala: Data artikel tidak dapat disimpan.  
   Solusi: Memeriksa koneksi database dan menggunakan prepared statement.


## Praktikum 13 – Pagination dan AJAX

### Deskripsi
Praktikum ini merupakan pengembangan dari project PHP OOP dan Framework Modular. Fitur yang ditambahkan adalah pagination dan pencarian artikel menggunakan Fetch API (AJAX).

### Fitur
- Menampilkan daftar artikel.
- Pagination dengan maksimal 10 artikel per halaman.
- Pencarian artikel berdasarkan judul.
- Pencarian tanpa reload halaman.
- Menampilkan pesan jika data tidak ditemukan.
- Menangani kegagalan request.

### Teknologi
- PHP
- MySQL
- JavaScript
- HTML
- Fetch API
- XAMPP

### File Tambahan
- `api/artikel-list.php`
- `assets/js/artikel-list.js`
- `module/artikel/index.php`

### Cara Menjalankan
1. Jalankan Apache dan MySQL melalui XAMPP.
2. Pastikan database sudah tersedia.
3. Simpan project di folder `htdocs`.
4. Buka browser.
5. Akses `http://localhost/lab10_php_oop/`.

### Endpoint API
`/lab10_php_oop/api/artikel-list.php`

Parameter:
- `q` untuk kata kunci pencarian.
- `page` untuk nomor halaman.

### Penjelasan
1. **LIMIT/OFFSET** digunakan untuk membatasi jumlah artikel yang ditampilkan setiap halaman dan menentukan posisi awal data.
2. **Fetch API** digunakan untuk mengambil data artikel dari server tanpa memuat ulang seluruh halaman.
3. **Debounce** digunakan untuk memberi jeda 350 milidetik setelah pengguna berhenti mengetik sebelum pencarian dijalankan.

### Pengujian
Pengujian dilakukan pada pagination, pencarian artikel, data kosong, perpindahan halaman, dan penanganan kegagalan request.

Hasil pengujian AJ-01 sampai AJ-08 dilakukan sesuai modul Praktikum 13.