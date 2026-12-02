# Praktikum 10 - PHP OOP dan Framework Modular

## Deskripsi
Project ini merupakan pengembangan aplikasi CRUD Data Barang menggunakan konsep Object Oriented Programming (OOP) dan Framework Modular dengan PHP dan MySQL.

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
4. Import database melalui file `database.sql`.
5. Sesuaikan konfigurasi database pada file `config.php`.
6. Buka aplikasi melalui browser:

`http://localhost/lab10_php_oop/`

## Struktur Folder
```text
lab10_php_oop/
├── assets/
├── class/
│   ├── Database.php
│   └── Form.php
├── config.php
├── database.sql
├── gambar/
├── helpers/
├── module/
│   ├── artikel/
│   ├── auth/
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
- Koneksi database menggunakan class Database.
- Pembuatan form menggunakan class Form.
- CRUD Data Barang.
- Upload dan ubah gambar barang.
- Login dan logout.
- Template header, sidebar, dan footer.
- Routing menggunakan front controller.
- Penanganan halaman 404.

## Pengujian
Pengujian dilakukan dengan mencoba:
1. Menampilkan daftar barang.
2. Menambahkan barang.
3. Mengubah data barang.
4. Menghapus barang.
5. Mengunggah gambar barang.
6. Login dan logout.
7. Mengakses halaman yang tidak tersedia untuk menguji 404.

## Kesimpulan
Praktikum ini menerapkan konsep OOP dan Framework Modular pada aplikasi PHP. Dengan penggunaan class, module, template, dan routing, kode program menjadi lebih terstruktur dan mudah dikelola.

## Database
Nama database: `latihan1`

Konfigurasi database dapat diubah melalui file `config.php` sesuai pengaturan MySQL yang digunakan.