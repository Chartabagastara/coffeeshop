================================================================================
                    COFFEE SHOP PAYAKUMBUM - WEB APPLICATION
================================================================================

PENDAHULUAN
-----------
Coffee Shop Payakumbuh adalah aplikasi web berbasis CodeIgniter 3 yang berfungsi
sebagai sistem informasi dan pemetaan lokasi coffee shop di wilayah Payakumbuh,
Sumatera Barat. Aplikasi ini memungkinkan pengguna untuk melihat daftar coffee
shop, lokasi pada peta interaktif, serta fitur administrasi untuk mengelola
data coffee shop.

TEKNOLOGI YANG DIGUNAKAN
------------------------
- Backend Framework: CodeIgniter 3 (PHP)
- Database: MySQL/MariaDB
- Frontend: HTML, CSS, JavaScript
- Maps Library: Leaflet.js (OpenStreetMap)
- Authentication: Session-based dengan Password Hashing (Bcrypt)
- Server: XAMPP (Apache, MySQL, PHP)

FITUR APLIKASI
--------------
1. HALAMAN UTAMA (HOME)
   - Peta interaktif menampilkan semua lokasi coffee shop
   - Daftar card coffee shop dengan informasi dasar
   - Navigasi ke halaman detail masing-masing coffee shop

2. SISTEM AUTENTIKASI
   - Login untuk admin dan pengguna
   - Session management dengan keamanan password (bcrypt)
   - Logout dan session destruction

3. FITUR ADMIN (CRUD)
   - Tambah coffee shop baru (dengan upload gambar)
   - Edit data coffee shop
   - Hapus data coffee shop
   - Upload gambar dengan validasi (jpg, jpeg, png, gif)
   - Batas ukuran gambar: 2MB

4. FITUR PUBLIK
   - Lihat daftar semua coffee shop
   - Lihat peta lokasi coffee shop
   - Lihat detail coffee shop
   - Galeri gambar coffee shop

5. DATA GEOJSON
   - Simpan data koordinat (latitude, longitude)
   - Simpan denah dalam format GeoJSON

STRUKTUR FOLDER
---------------
coffeeshop/
├── application/              # Folder aplikasi CodeIgniter
│   ├── config/               # Konfigurasi database, routes, dll
│   ├── controllers/          # Kontroler aplikasi
│   │   ├── Auth.php          # Controller autentikasi
│   │   ├── Coffeeshop.php    # Controller utama coffee shop
│   │   └── Home.php          # Controller halaman utama
│   ├── helpers/              # Helper (auth_helper.php)
│   ├── models/               # Model database
│   │   ├── Auth_model.php    # Model autentikasi
│   │   └── M_coffeeshop.php  # Model coffee shop
│   └── views/                # View/tampilan
│       ├── auth/             # View login
│       ├── coffeeshop/       # View coffee shop
│       ├── layout/           # Template/layout
│       └── v_home.php        # View halaman utama dengan peta
├── assets/                   # Asset static (CSS, JS, images)
├── system/                   # Folder sistem CodeIgniter
├── uploads/                  # Folder upload gambar
├── coffee_shop.sql           # Database schema dan data contoh
├── index.php                 # Entry point aplikasi
└── readme.txt                # File ini

INSTALASI
---------
1. PERSYARATAN SISTEM
   - PHP versi 5.6 atau lebih baru (disarankan PHP 7.4+)
   - MySQL/MariaDB
   - Web server (Apache/XAMPP)
   - Ekstensi PHP: mysqli, mbstring, json, fileinfo

2. LANGKAH INSTALASI
   a. Clone atau copy folder "coffeeshop" ke direktori web server
      (contoh: htdocs/ untuk XAMPP)
   
   b. Buat database baru di phpMyAdmin dengan nama:
      coffee_shop
   
   c. Import file coffee_shop.sql ke database tersebut:
      - Buka phpMyAdmin
      - Pilih database coffee_shop
      - Klik tab "Import"
      - Pilih file coffee_shop.sql
      - Klik "Go" untuk import
   
   d. Konfigurasi database di application/config/database.php:
      $db['default'] = array(
          'hostname' => 'localhost',
          'username' => 'root',      // Username MySQL Anda
          'password' => '',         // Password MySQL Anda
          'database' => 'coffee_shop',
          'dbdriver' => 'mysqli',
      );
   
   e. Akses aplikasi melalui browser:
      http://localhost/coffeeshop/

3. AKUN ADMIN DEFAULT
   Username: admin
   Password: admin123
   
   Catatan: Segera ubah password setelah pertama kali login untuk keamanan.

DATABASE STRUCTURE
------------------
Tabel: coffee_shops
- id: INT (Primary Key, Auto Increment)
- nama_coffee_shop: VARCHAR(255)
- alamat: TEXT
- menu: SET ('minuman coffee', 'minuman non coffee', 'makanan ringan', 'makanan berat')
- nomor_telepon: VARCHAR(20)
- email: VARCHAR(255)
- jam_operasional: VARCHAR(50)
- pemilik_coffee_shop: VARCHAR(255)
- warna: VARCHAR(7) (Warna marker di peta)
- gambar: TEXT (Nama file gambar)
- denah_geojson: LONGTEXT (Data GeoJSON untuk peta)
- created_at: TIMESTAMP
- updated_at: TIMESTAMP
- latitude: DECIMAL(10,8)
- longitude: DECIMAL(11,8)

Tabel: users
- id: INT (Primary Key, Auto Increment)
- username: VARCHAR(50) (Unique)
- password: VARCHAR(255) (Bcrypt hash)
- is_admin: TINYINT(1) (1 = admin, 0 = user)
- created_at: TIMESTAMP

CARA PENGGUNAAN
----------------
1. MENAMPILKAN PETA
   - Buka halaman utama untuk melihat peta interaktif
   - Klik marker untuk melihat info popup
   - Klik peta untuk melihat koordinat

2. LOGIN SEBAGAI ADMIN
   - Klik tombol "Login" di navigasi
   - Masukkan username dan password
   - Admin dapat menambah, edit, dan hapus data

3. MENAMBAH DATA COFFEE SHOP (ADMIN)
   - Login sebagai admin
   - Klik tombol "Tambah" atau navigasi ke form tambah
   - Isi formulir dengan lengkap
   - Upload gambar coffee shop (maks 2MB, format: jpg/jpeg/png/gif)
   - Klik "Simpan"

4. MELIHAT DETAIL
   - Klik card coffee shop atau marker di peta
   - Klik tombol "Lihat Detail"
   - Lihat informasi lengkap coffee shop

5. EDIT/HAPUS DATA (ADMIN)
   - Login sebagai admin
   - Buka halaman daftar coffee shop
   - Klik tombol "Edit" atau "Hapus"
   - Konfirmasi tindakan

6. MELIHAT GALERI
   - Navigasi ke halaman galeri
   - Lihat semua gambar coffee shop

URL ROUTES
----------
- /                     : Halaman utama dengan peta
- /auth/login           : Halaman login
- /auth/logout          : Logout
- /coffeeshop           : Daftar coffee shop (list)
- /coffeeshop/add       : Tambah coffee shop baru
- /coffeshop/edit/{id}  : Edit coffee shop
- /coffeeshop/delete/{id}: Hapus coffee shop
- /coffeeshop/detail/{id}: Detail coffee shop
- /coffeeshop/galeri    : Galeri gambar

PENGEMBANGAN MASA DEPAN
------------------------
- Integrasi API peta (Google Maps, Mapbox)
- Sistem review dan rating coffee shop
- Fitur pencarian dan filter
- Responsive design yang lebih baik
- Mobile app version
- Sistem reservasi meja
- Integrasi media sosial
- Multi-language support

LISENSI
-------
Aplikasi ini dikembangkan menggunakan CodeIgniter yang menggunakan lisensi MIT.
Silakan lihat file license.txt untuk informasi lebih lanjut.

KREDIT
------
- Framework: CodeIgniter (https://codeigniter.com)
- Maps: Leaflet.js (https://leafletjs.com)
- Data Peta: OpenStreetMap (https://www.openstreetmap.org)
- Icon: Font Awesome (https://fontawesome.com)

KONTAK & SUPPORT
----------------
Untuk pertanyaan atau dukungan teknis, silakan hubungi:
Email: Charta.bagas@gmail.com

================================================================================
                              README.TXT
                    Created: February 2025
================================================================================

