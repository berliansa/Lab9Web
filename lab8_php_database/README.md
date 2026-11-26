# Laporan Praktikum 8: PHP dan Database MySQL
Repositori ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Web - Praktikum 8 (*Lab8Web) yang berfokus pada implementasi koneksi database MySQL menggunakan PHP serta pembangunan aplikasi CRUD (*Create, Read, Update, Delete) sederhana untuk pengelolaan data barang.

## Identitas Mahasiswa
* Nama: Berliansa
* NIM: 312510324
* Mata Kuliah: Pemrograman Web

---

## Perangkat dan Cara Menjalankan Server Lokal
* Perangkat: Laptop/PC, Web Browser, Visual Studio Code, PHP, MySQL (phpMyAdmin), dan Server Lokal (XAMPP).
* Cara Menjalankan:
  1. Menyalakan layanan *Apache* dan *MySQL* melalui aplikasi XAMPP Control Panel.
  2. Menyimpan seluruh file proyek ke dalam direktori web server (htdocs/lab8_php_database).
  3. Membuka browser dan mengakses phpMyAdmin melalui http://localhost/phpmyadmin/ serta menjalankan aplikasi melalui http://localhost/lab8_php_database/.

---

## Langkah-Langkah Praktikum dan Penjelasan

### Tahap 1: Persiapan Database MySQL
Pada tahap ini dilakukan pembuatan database dan tabel sebagai tempat penyimpanan data barang melalui phpMyAdmin.

#### 1. Membuat Database dan Tabel data_barang
Membuat database baru bernama latihan1, kemudian membuat tabel data_barang yang terdiri dari kolom id_barang (Primary Key, Auto Increment), kategori, nama, gambar, harga_beli, harga_jual, dan stok.

![Struktur Tabel data_barang](screenshots/01_struktur_tabel_data_barang.png)

#### 2. Menambahkan Data Awal Barang
Menjalankan perintah SQL INSERT INTO untuk memasukkan 3 data awal barang elektronik (HP Samsung Android, HP Xiaomi Android, dan HP OPPO Android) ke dalam tabel data_barang.

![Data Awal Barang](screenshots/02_data_awal_barang.png)

---

### Tahap 2: Koneksi Database PHP dan Menampilkan Data (Read)
Tahap ini berfokus pada penghubungan skrip PHP dengan database MySQL serta menampilkan isi tabel ke halaman web.

#### 3. Membuat File Koneksi Database (koneksi.php)
Membuat file koneksi.php menggunakan fungsi mysqli_connect() untuk menghubungkan aplikasi dengan server localhost dan database latihan1, kemudian mengujinya melalui browser hingga muncul konfirmasi koneksi berhasil.

![Koneksi Database Berhasil](screenshots/03_koneksi_database_berhasil.png)

#### 4. Menampilkan Data Barang (index.php dan style.css)
Membuat halaman utama index.php untuk mengambil seluruh data dari tabel data_barang menggunakan query SELECT * FROM data_barang dan menampilkannya dalam bentuk tabel HTML yang dirapikan menggunakan style.css, lengkap dengan tautan menu Tambah Barang, Ubah, dan Hapus.

![Tampilan Data Barang](screenshots/04_tampilan_data_barang.png)

---

### Tahap 3: Implementasi Operasi Create, Update, dan Delete (CRUD)
Melengkapi aplikasi web dengan fitur penambahan data baru beserta unggah gambar, pembaruan data, dan penghapusan data.

#### 5. Menambah Data Barang (tambah.php) — Create
Membuat formulir input data barang pada file tambah.php menggunakan metode POST dan atribut enctype="multipart/form-data" agar dapat memproses unggahan file gambar ke dalam folder gambar/ sekaligus menyimpan data ke database.

* Tampilan Form Tambah Barang Sebelum Diisi:
  ![Form Tambah Barang](screenshots/05_form_tambah_barang.png)

* Hasil Penambahan Data Baru (Laptop ASUS):
  ![Data Barang Berhasil Ditambahkan](screenshots/06_data_barang_berhasil_ditambahkan.png)

#### 6. Mengubah Data Barang (ubah.php) — Update
Membuat halaman ubah.php yang mengambil data barang berdasarkan parameter id ($_GET['id']) untuk ditampilkan kembali di dalam formulir edit, lalu memperbarui perubahan data ke database menggunakan query UPDATE data_barang SET ... WHERE id_barang = ....

* Tampilan Form Ubah Barang dengan Data Terisi:
  ![Form Ubah Barang](screenshots/07_form_ubah_barang.png)

* Hasil Pembaruan Data Barang (Laptop ASUS VivoBook):
  ![Data Barang Berhasil Diubah](screenshots/08_data_barang_berhasil_diubah.png)

#### 7. Menghapus Data Barang (hapus.php) — Delete
Membuat skrip hapus.php untuk menghapus baris data tertentu berdasarkan id_barang yang dikirimkan melalui URL menggunakan query DELETE FROM data_barang WHERE id_barang = ..., lalu mengarahkan halaman kembali ke index.php.

![Data Barang Berhasil Dihapus](screenshots/09_data_barang_berhasil_dihapus.png)

---

## Struktur Direktori Proyek

* lab8_php_database/
  * screenshots/
    * 01_struktur_tabel_data_barang.png
    * 02_data_awal_barang.png
    * 03_koneksi_database_berhasil.png
    * 04_tampilan_data_barang.png
    * 05_form_tambah_barang.png
    * 06_data_barang_berhasil_ditambahkan.png
    * 07_form_ubah_barang.png
    * 08_data_barang_berhasil_diubah.png
    * 09_data_barang_berhasil_dihapus.png
  * hapus.php
  * index.php
  * koneksi.php
  * README.md
  * style.css
  * tambah.php
  * ubah.php

---

## Kesimpulan Praktikum
Melalui Praktikum 8 ini, saya memahami cara merancang database dan tabel di MySQL menggunakan phpMyAdmin serta menghubungkannya dengan PHP melalui fungsi mysqli_connect(). Penerapan operasi CRUD (Create, Read, Update, Delete) menggunakan perintah SQL (INSERT, SELECT, UPDATE, dan DELETE) yang dipadukan dengan pengelolaan form dan unggah file gambar memungkinkan pembuatan aplikasi pengelolaan data berbasis web yang dinamis.