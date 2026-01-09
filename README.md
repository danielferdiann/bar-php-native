# 🥂 Sistem Informasi Bar (Daniel Bar)

Sistem manajemen bar berbasis web sederhana yang dibangun menggunakan **PHP Native** dan **MySQL**. Aplikasi ini memudahkan pelanggan untuk memesan menu dan admin untuk mengelola pesanan.

![Status](https://img.shields.io/badge/Status-Active-green)
![PHP](https://img.shields.io/badge/PHP-Native-blue)
![MySQL](https://img.shields.io/badge/Database-MySQL-orange)

## 📸 Screenshots 
<img width="1891" height="996" alt="Screenshot 2026-01-09 092002" src="https://github.com/user-attachments/assets/fbcc6be4-deb4-4c73-95c2-a28875ad4a96" />
<img width="1882" height="1004" alt="Screenshot 2026-01-09 092352" src="https://github.com/user-attachments/assets/dcc01a18-9620-495e-963a-440af538581f" />
<img width="518" height="872" alt="Screenshot 2026-01-09 092438" src="https://github.com/user-attachments/assets/e240fb86-57b7-4381-994f-33e2d7ac2825" />
<img width="1872" height="998" alt="Screenshot 2026-01-09 092523" src="https://github.com/user-attachments/assets/41e3ce00-21ae-4a2e-86f6-f7def974996c" />


## ✨ Fitur Utama

### 👨‍💼 Halaman Admin
* **Login Admin:** Keamanan menggunakan MD5.
* **Dashboard:** Melihat ringkasan data.
* **Kelola Menu:** Tambah, Edit, dan Hapus (CRUD) daftar makanan/minuman.
* **Kelola Transaksi:** Melihat pesanan masuk dari pelanggan.
* **Laporan:** Mencetak struk atau laporan penjualan.

### 🧑‍🤝‍🧑 Halaman Pelanggan
* **Login Pelanggan:** Masuk menggunakan Nama & Nomor Meja.
* **Pemesanan:** Memilih menu makanan/minuman.
* **Keranjang Belanja:** Melihat total harga sebelum checkout.

## 🛠️ Teknologi yang Digunakan
* **Bahasa:** PHP (Native / Tanpa Framework)
* **Database:** MySQL
* **Frontend:** HTML, CSS (Bootstrap/Custom), Javascript
* **Server:** XAMPP (Apache)

## 🚀 Cara Install (Di Localhost)

Jika ingin menjalankan project ini di komputer sendiri, ikuti langkah ini:

1.  **Clone Repository**
    ```bash
    git clone [https://github.com/username-kamu/nama-repo.git](https://github.com/username-kamu/nama-repo.git)
    ```
2.  **Pindahkan Folder**
    Salin folder project ke dalam `C:/xampp/htdocs/`.

3.  **Import Database**
    * Buka `localhost/phpmyadmin`.
    * Buat database baru dengan nama **`db_restoran`**.
    * Import file `db_restoran.sql` yang ada di folder project.

4.  **Konfigurasi Koneksi**
    Buka file `koneksi.php` dan sesuaikan settingannya:
    ```php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "db_restoran";
    ```

5.  **Jalankan Website**
    Buka browser dan ketik: `localhost/nama-folder-project`

## 👤 Author
**Daniel Ferdian Napitupulu**
* GitHub: [Profile GitHub Saya](https://github.com/danielferdiann)

---
*Dibuat untuk tujuan belajar dan pengembangan portofolio.*
