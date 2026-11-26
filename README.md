# Laporan Praktikum 9: PHP Modular
Repositori ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Web - Praktikum 9 (*Lab9Web*).

## Tujuan Project
Project ini bertujuan untuk menerapkan konsep *modularisasi program* pada aplikasi web berbasis PHP dengan cara memisahkan kode program ke dalam beberapa file sesuai fungsi dan tanggung jawabnya. Melalui pendekatan ini, komponen tampilan bersama (template), konfigurasi koneksi database, kumpulan function bantu (helpers), fitur modul CRUD, serta pengaturan alur halaman (routing dengan whitelist) dapat dikelola secara terstruktur, aman, dan mudah dikembangkan kembali tanpa pengulangan kode.

---

## Identitas Mahasiswa
* *Nama:* Berliansa
* *NIM:* 312510324
* *Mata Kuliah:* Pemrograman Web

---

## Kebutuhan Perangkat dan Cara Menjalankan Aplikasi

### Kebutuhan Perangkat
* *Sistem Operasi:* Windows
* *Web Server & Database:* XAMPP (Apache dan MySQL/MariaDB serta phpMyAdmin)
* *Bahasa Pemrograman:* PHP
* *Code Editor:* Visual Studio Code
* *Web Browser:* Google Chrome / Microsoft Edge / Mozilla Firefox

### Cara Menjalankan Aplikasi
1. Buka aplikasi *XAMPP Control Panel, lalu jalankan layanan **Apache* dan *MySQL* hingga berstatus Running.
2. Salin atau simpan folder proyek ke dalam direktori web server lokal (C:\xampp\htdocs\lab9_php_modular atau C:\xampp\htdocs\Lab9Web).
3. Buka web browser dan akses http://localhost/phpmyadmin/ untuk memastikan database dan tabel aplikasi CRUD sudah tersedia.
4. Jalankan aplikasi melalui browser dengan mengakses alamat http://localhost/lab9_php_modular/index.php (atau http://localhost/Lab9Web/).

---

## Struktur Direktori Proyek
Berikut adalah susunan direktori dan fungsi masing-masing bagian pada aplikasi PHP Modular:

* *Lab9Web/*
  * *assets/*
    * *css/*
      * style.css
    * *js/*
  * *config/*
    * database.php
  * *helpers/*
    * functions.php
  * *modules/*
    * *auth/*
    * *user/*
      * add.php
      * delete.php
      * edit.php
      * list.php
  * *screenshots/*
    * 01_Pengujian_Include.png
    * 02_Pengujian_Require.png
    * 03_Halaman_Home.png
    * 04_Halaman_About.png
    * 05_Pengujian_Function.png
    * 06_Hasil_Perhitungan_Halaman2.png
    * 07_Struktur_Folder_Modular.png
    * 08_Halaman_Dashboard.png
    * 09_Pengujian_Routing_404.png
    * 10_Koneksi_Database_PHPMyAdmin.png
    * 11_Daftar_Data_Barang.png
    * 12_Tambah_Data_Barang.png
    * 13_Pengujian_Edit_dan_Hapus.png
    * 14_Latihan1_Template_Multi_Halaman.png
    * 15_Latihan2_Library_Function.png
    * 16_Latihan3_Router_Aman.png
    * 17_Latihan4_Refactoring_CRUD.png
    * 18_Tantangan_Menu_Aktif.png
    * 19_Tantangan_Pesan_Flash.png
    * 20_Tantangan_URL_Rewrite.png
  * *views/*
    * 404.php
    * dashboard.php
    * footer.php
    * header.php
  * .htaccess
  * index.php
  * README.md

### Penjelasan Tanggung Jawab Direktori & File Utama
* *index.php*: Titik masuk utama (*entry point) aplikasi yang bertindak sebagai router untuk memvalidasi parameter URL page dan memuat halaman yang sesuai.
* *config/*: Menyimpan file konfigurasi aplikasi, khususnya database.php untuk pengaturan koneksi ke database MySQL.
* *views/*: Menyimpan komponen tampilan bersama seperti header.php, footer.php, dashboard.php, dan halaman error 404.php.
* *helpers/*: Menyimpan kumpulan *function umum pada functions.php (seperti format rupiah, escaping HTML, validasi, dan pesan flash) agar dapat dipakai ulang di berbagai modul.
* *modules/*: Menyimpan modul-modul fitur aplikasi yang dikelompokkan berdasarkan fungsinya, seperti modul pengelolaan data (list.php, add.php, edit.php, delete.php) dan autentikasi (login.php, logout.php).
* *assets/*: Menyimpan file statis pendukung antarmuka seperti file stylesheet (css/) dan skrip (js/).
* *.htaccess*: Mengatur aturan *URL rewriting pada server Apache agar URL terlihat lebih ringkas tanpa menampilkan index.php?page=.

---

## Daftar Rute Aplikasi
Aplikasi menggunakan mekanisme whitelist routing melalui parameter ?page= pada index.php. Berikut daftar rute yang terdaftar:

| Parameter Rute (page) | URL Akses | File Target | Keterangan |
| :--- | :--- | :--- | :--- |
| dashboard (default) | index.php atau index.php?page=dashboard | views/dashboard.php | Menampilkan halaman utama / dashboard aplikasi |
| user/list | index.php?page=user/list | modules/user/list.php | Menampilkan daftar data (Read) |
| user/add | index.php?page=user/add | modules/user/add.php | Menampilkan dan memproses form tambah data (Create) |
| user/edit | index.php?page=user/edit&id=... | modules/user/edit.php | Menampilkan dan memproses form ubah data (Update) |
| user/delete | index.php?page=user/delete&id=... | modules/user/delete.php | Memproses penghapusan data (Delete) |
| Rute tidak terdaftar | index.php?page=tidak-ada | views/404.php | Menampilkan halaman error status HTTP 404 Not Found |

---

## Langkah-Langkah Praktikum dan Penjelasan

### Tahap 1: Konsep Pemanggilan File (include dan require)
Pada tahap ini dilakukan pengujian perbedaan perilaku antara include dan require ketika file target (pesan.php) tidak ditemukan.

#### 1. Pengujian include
Menggunakan include untuk memanggil file. Ketika file tidak ditemukan, PHP memunculkan pesan peringatan (Warning), tetapi eksekusi baris kode di bawahnya tetap dilanjutkan.

![Pengujian Include](screenshots/01_Pengujian_Include.png)

#### 2. Pengujian require
Menggunakan require untuk memanggil file wajib. Ketika file tidak ditemukan, PHP menghasilkan Fatal Error dan langsung menghentikan eksekusi program.

![Pengujian Require](screenshots/02_Pengujian_Require.png)

---

### Tahap 2: Membuat Template Layout dengan PHP
Memisahkan kerangka antarmuka yang digunakan bersama ke dalam header.php dan footer.php, serta memanggilnya menggunakan require_once pada halaman konten.

#### 3. Halaman Home (home.php)
Menampilkan halaman beranda yang memuat bagian header, navigasi, dan footer dari template bersama.

![Halaman Home](screenshots/03_Halaman_Home.png)

#### 4. Halaman About (about.php)
Menampilkan halaman tentang aplikasi dengan tampilan header dan footer yang tetap konsisten tanpa menyalin ulang kode HTML.

![Halaman About](screenshots/04_Halaman_About.png)

---

### Tahap 3: Pembuatan dan Penggunaan Function pada PHP
Membuat berbagai function (tanpa parameter, dengan parameter, nilai return, serta type declaration) dan memisahkannya ke dalam file helper agar dapat digunakan ulang.

#### 5. Pengujian Function
Menguji pemanggilan function perhitungan dan pemformatan teks dari file helper.

![Pengujian Function](screenshots/05_Pengujian_Function.png)

#### 6. Hasil Perhitungan pada Halaman Kedua
Memanggil kembali function helper yang sama pada halaman berbeda untuk membuktikan efektivitas penggunaan ulang kode (reusability).

![Hasil Perhitungan Halaman 2](screenshots/06_Hasil_Perhitungan_Halaman2.png)

---

### Tahap 4: Penataan Struktur Direktori Modular
Mengorganisasi seluruh file proyek ke dalam folder config, views, helpers, modules, dan assets sesuai tanggung jawab masing-masing.

#### 7. Struktur Folder Modular
Tampilan susunan direktori proyek modular di dalam Visual Studio Code / Explorer.

![Struktur Folder Modular](screenshots/07_Struktur_Folder_Modular.png)

---

### Tahap 5: Routing Sederhana dengan Parameter URL
Menerapkan index.php sebagai pengatur rute menggunakan array $routes (whitelist) untuk memetakan parameter URL page ke file modul yang diizinkan.

#### 8. Halaman Dashboard
Akses default ke index.php yang otomatis memuat views/dashboard.php di antara header.php dan footer.php.

![Halaman Dashboard](screenshots/08_Halaman_Dashboard.png)

#### 9. Pengujian Routing 404
Menguji akses dengan parameter page yang tidak terdaftar pada whitelist. Aplikasi merespons dengan kode status 404 dan menampilkan halaman views/404.php.

![Pengujian Routing 404](screenshots/09_Pengujian_Routing_404.png)

---

### Tahap 6: Integrasi Aplikasi Database CRUD ke Struktur Modular
Mengintegrasikan aplikasi CRUD database dari praktikum sebelumnya ke dalam arsitektur modular dengan satu file koneksi config/database.php.

#### 10. Koneksi Database dan phpMyAdmin
Memastikan database dan tabel pada phpMyAdmin terhubung dengan baik melalui config/database.php.

![Koneksi Database PHPMyAdmin](screenshots/10_Koneksi_Database_PHPMyAdmin.png)

#### 11. Menampilkan Daftar Data (list.php)
Menampilkan seluruh data barang dari database melalui rute index.php?page=user/list dengan format rupiah dari helper.

![Daftar Data Barang](screenshots/11_Daftar_Data_Barang.png)

#### 12. Menambah Data (add.php)
Menambahkan data baru melalui formulir pada rute index.php?page=user/add.

![Tambah Data Barang](screenshots/12_Tambah_Data_Barang.png)

#### 13. Pengujian Edit dan Hapus Data (edit.php & delete.php)
Menguji pembaruan data melalui rute user/edit serta penghapusan data melalui rute user/delete.

![Pengujian Edit dan Hapus](screenshots/13_Pengujian_Edit_dan_Hapus.png)

---

### Tahap 7: Latihan Terstruktur
Mengerjakan empat latihan terstruktur untuk memperdalam pemahaman modularisasi dan keamanan routing.

#### 14. Latihan 1 — Template Multi-Halaman
Implementasi template bersama pada halaman Home, Profil, dan Kontak dengan navigasi yang saling terhubung.

![Latihan 1 Template Multi Halaman](screenshots/14_Latihan1_Template_Multi_Halaman.png)

#### 15. Latihan 2 — Library Function
Pembuatan dan pengujian minimal empat function (formatRupiah(), hitungDiskon(), validasiEmail(), dan ringkasTeks()) di dalam helpers/functions.php.

![Latihan 2 Library Function](screenshots/15_Latihan2_Library_Function.png)

#### 16. Latihan 3 — Router Aman
Pengembangan router dengan minimal lima rute terdaftar serta validasi input URL agar terhindar dari celah path traversal.

![Latihan 3 Router Aman](screenshots/16_Latihan3_Router_Aman.png)

#### 17. Latihan 4 — Refactoring CRUD
Hasil akhir refactoring aplikasi CRUD praktikum sebelumnya ke dalam struktur folder modular yang rapi.

![Latihan 4 Refactoring CRUD](screenshots/17_Latihan4_Refactoring_CRUD.png)

---

### Tahap 8: Tantangan Mandiri
Menambahkan fitur peningkatan fungsionalitas dan pengalaman pengguna pada aplikasi modular.

#### 18. Menu Aktif (Active Navigation)
Menandai tautan menu navigasi yang sedang aktif berdasarkan nilai parameter rute yang dibuka.

![Tantangan Menu Aktif](screenshots/18_Tantangan_Menu_Aktif.png)

#### 19. Pesan Flash (Flash Message)
Menampilkan notifikasi status berhasil atau gagal setelah pengguna melakukan operasi tambah, ubah, atau hapus data.

![Tantangan Pesan Flash](screenshots/19_Tantangan_Pesan_Flash.png)

#### 20. URL Rewrite dengan .htaccess
Menerapkan aturan RewriteCond dan RewriteRule pada .htaccess sehingga URL dapat diakses secara ringkas (contoh: /user/list).

![Tantangan URL Rewrite](screenshots/20_Tantangan_URL_Rewrite.png)

---

## Kendala dan Cara Mengatasi
Selama pengerjaan Praktikum 9, terdapat beberapa kendala yang ditemukan, yaitu:

1. *Halaman edit belum menampilkan formulir perubahan data.*
   Kendala terjadi karena halaman edit masih menampilkan konten contoh pengguna. Cara mengatasinya adalah memperbaiki isi file modules/user/edit.php agar sesuai dengan proses edit data barang serta memeriksa kembali routing aplikasi.

2. *Penyesuaian struktur direktori dan pemanggilan file.*
   Pada awal pengerjaan diperlukan penyesuaian lokasi file konfigurasi, helper, template, dan modul. Kendala diatasi dengan mengelompokkan file berdasarkan fungsinya serta menyesuaikan path pemanggilan file menggunakan konstanta __DIR__.

Setelah perbaikan dilakukan, aplikasi dapat dijalankan dan pengujian seluruh fitur berhasil dilakukan.

---

## Jawaban Pertanyaan Pemahaman
1. *Jelaskan pengertian modularisasi program dan minimal tiga manfaatnya.*  
   Modularisasi adalah pemisahan program menjadi beberapa bagian sesuai fungsinya. Manfaatnya:
   * Kode lebih terstruktur.
   * Mengurangi pengulangan kode.
   * Memudahkan perawatan dan pengembangan aplikasi.

2. *Apa perbedaan include dan require ketika file yang dipanggil tidak ditemukan?*  
   include menghasilkan peringatan (Warning) tetapi program masih bisa berjalan, sedangkan require menghasilkan error fatal (Fatal Error) sehingga program berhenti.

3. *Mengapa require_once sesuai digunakan untuk memuat konfigurasi database?*  
   Karena memastikan file konfigurasi hanya dimuat satu kali sehingga menghindari deklarasi ulang dan koneksi yang tidak diperlukan.

4. *Jelaskan perbedaan parameter, argumen, dan nilai return pada *function.**  
   * *Parameter:* variabel dalam deklarasi function.
   * *Argumen:* nilai yang dikirim saat function dipanggil.
   * *Return:* nilai yang dikembalikan oleh function.

5. *Mengapa header dan footer sebaiknya dipisahkan dari konten halaman?*  
   Agar tampilan konsisten, tidak perlu menulis ulang kode, dan lebih mudah diperbarui.

6. *Apa fungsi index.php pada pola *routing yang dipraktikkan?**  
   Sebagai pintu masuk aplikasi (entry point) yang menentukan halaman mana yang ditampilkan berdasarkan parameter URL.

7. *Mengapa *router sebaiknya menggunakan whitelist rute?**  
   Untuk membatasi halaman yang boleh diakses dan meningkatkan keamanan aplikasi.

8. *Apa risiko jika input page langsung digabungkan menjadi *path file yang di-require?**  
   Dapat menyebabkan akses file yang tidak seharusnya, termasuk risiko path traversal.

9. *Apa fungsi aturan RewriteCond dan RewriteRule pada .htaccess?*  
   RewriteCond menentukan kondisi sebelum aturan dijalankan, sedangkan RewriteRule mengatur perubahan atau pengalihan URL.

10. *Sebutkan bagian aplikasi CRUD yang paling tepat dipindahkan ke config, views, helpers, dan modules.*  
    * *config:* koneksi database.
    * *views:* header, footer, dan tampilan bersama.
    * *helpers:* function umum.
    * *modules:* fitur CRUD seperti tambah, tampil, ubah, dan hapus data.

---

## Kesimpulan Praktikum
Melalui Praktikum 9 ini, saya memahami pentingnya penerapan modularisasi dalam pengembangan aplikasi web PHP menggunakan require_once dan include, pemisahan template layout (header.php dan footer.php), serta pembuatan function bantuan pada file helpers. Penerapan whitelist routing di index.php yang diintegrasikan dengan operasi CRUD database menghasilkan struktur kode yang jauh lebih rapi, aman dari path traversal, dan mudah dipelihara.
