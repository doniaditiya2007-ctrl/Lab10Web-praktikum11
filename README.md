# Lab10Web — Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Project ini merupakan **lanjutan dari base project Praktikum 10** yang diberikan. Struktur class, module, template, routing, database artikel/kategori, dan halaman latihan yang sudah ada tetap dipertahankan. Praktikum 11 menambahkan registrasi, login, logout, session, profil, dan pembatasan hak akses.

## 1. Teknologi dan kebutuhan

- PHP 8+ dengan ekstensi MySQLi
- Apache dan MySQL/MariaDB melalui XAMPP atau Laragon
- Visual Studio Code
- Browser
- CMD Windows untuk menjalankan perintah SQL

Project ini dapat dijalankan tanpa phpMyAdmin.

## 2. Struktur direktori

```text
Lab10Web/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── assets/
│   └── style.css
├── class/
│   ├── Database.php
│   ├── Form.php
│   ├── Mobil.php
│   └── Auth.php                 (baru)
├── module/
│   ├── artikel/                 (CRUD Praktikum 10)
│   ├── kategori/                (CRUD Praktikum 10)
│   ├── auth/                    (baru)
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/
│   │   └── index.php            (baru)
│   ├── profile/
│   │   └── index.php            (pengembangan)
│   └── admin/
│       └── kelola.php           (pengembangan role)
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
└── screenshots/
    └── README.md
```

## 3. Instalasi dan konfigurasi

1. Ekstrak folder `Lab10Web` ke `C:\xampp\htdocs\Lab10Web`.
2. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
3. Buka CMD dan masuk ke folder MySQL:

   ```bat
   cd C:\xampp\mysql\bin
   mysql -u root
   ```

   Jika akun MySQL menggunakan password, jalankan `mysql -u root -p`.

4. Pada prompt MariaDB/MySQL, impor database:

   ```sql
   source C:/xampp/htdocs/Lab10Web/database.sql;
   ```

5. Periksa `config.php`. Pengaturan awal project menggunakan `localhost`, username `root`, password kosong, dan database `lab10web`. Sesuaikan apabila konfigurasi lokal berbeda.
6. Pastikan `mod_rewrite` Apache aktif dan `.htaccess` diizinkan oleh konfigurasi Apache (`AllowOverride All`).
7. Buka `http://localhost/Lab10Web/`.

> Jika nama folder project diganti, sesuaikan `RewriteBase` pada `.htaccess` dan awalan URL `/Lab10Web/` pada file PHP.

## 4. Perubahan database

Tabel `users` digunakan untuk menyimpan akun. Struktur minimumnya:

| Kolom | Tipe | Fungsi |
|---|---|---|
| id | INT, primary key | Identitas pengguna |
| nama | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(150), UNIQUE | Email untuk login |
| password_hash | VARCHAR(255) | Hasil password_hash(), bukan password asli |
| role | VARCHAR(20) | Hak akses `user` atau `admin` |
| created_at | TIMESTAMP | Waktu akun dibuat |

Database baru dibuat dengan menjalankan `database.sql`. Bila database Praktikum 10 sudah ada, impor file ini akan mempertahankan tabel dan data lama karena menggunakan `CREATE TABLE IF NOT EXISTS`.

Apabila tabel `users` lama sudah terlanjur dibuat dengan kolom `id`, `nama`, dan `email`, lakukan migrasi bertahap. Periksa dahulu struktur tabel dengan `DESCRIBE users;`. Kemudian tambahkan kolom berikut:

```sql
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Akun lama perlu melakukan registrasi ulang melalui aplikasi atau diberi password hash yang valid. Setelah seluruh baris memiliki hash, kolom dapat diubah menjadi `NOT NULL`:

```sql
ALTER TABLE users
  MODIFY password_hash VARCHAR(255) NOT NULL;
```

Jangan mengisi kolom dengan password teks biasa. Pastikan email memiliki indeks UNIQUE.

## 5. Daftar route

| Route | Keterangan | Akses |
|---|---|---|
| `/artikel/index` | Daftar artikel | Publik |
| `/artikel/tambah` | Tambah artikel | Login |
| `/artikel/ubah?id=1` | Ubah artikel | Login |
| `/artikel/hapus?id=1` | Hapus artikel | Login |
| `/kategori/index` | Daftar kategori | Login untuk menu pengelolaan |
| `/kategori/tambah` | Tambah kategori | Login |
| `/kategori/ubah?id=1` | Ubah kategori | Login |
| `/kategori/hapus?id=1` | Hapus kategori | Login |
| `/auth/register` | Registrasi akun | Publik |
| `/auth/login` | Login | Publik |
| `/auth/logout` | Logout | Login |
| `/dashboard/index` | Dashboard pengguna | Login |
| `/profile/index` | Profil dari session | Login |
| `/admin/kelola` | Pengelolaan role pengguna | Admin |

Router tetap menggunakan whitelist. Path file tidak dibentuk langsung dari masukan URL. Pengguna tanpa login diarahkan ke halaman login saat membuka route terlindungi. Pengguna biasa yang mencoba route admin akan menerima status HTTP 403.

## 6. Penjelasan bagian program

### `config.php`
Menyimpan konfigurasi koneksi database seperti host, username, password, dan nama database. File ini dipanggil oleh class `Database`, sehingga pengaturan koneksi tidak perlu ditulis berulang kali.

### `class/Database.php`
Mengelola koneksi MySQLi dan operasi data. Method Praktikum 10 untuk artikel dan kategori tetap digunakan. Praktikum 11 menambahkan `findUserByEmail()` untuk mencari akun berdasarkan email dan `registerUser()` untuk memasukkan pengguna baru. Query menggunakan prepared statement agar input tidak ditempel langsung ke SQL. Method tambahan `getUsers()` dan `updateUserRole()` digunakan pada halaman admin.

### `class/Auth.php`
Menjadi pusat pemeriksaan autentikasi dan otorisasi. `check()` memeriksa apakah session pengguna tersedia. `user()` mengambil data pengguna dari session. `requireLogin()` menolak pengunjung yang belum login. `requireRole()` memastikan role pengguna sesuai dengan hak akses yang diminta.

### `index.php`
Berfungsi sebagai front controller. `session_start()` dipanggil sebelum template ditampilkan. File class dimuat dengan `require_once`, URL dipecah menjadi nama modul dan halaman, kemudian dicocokkan dengan daftar route yang diizinkan. Route terlindungi diperiksa sebelum modul dijalankan.

### `module/auth/register.php`
Menerima nama, email, password, dan konfirmasi password. Server memvalidasi data, memeriksa email, memastikan password minimal delapan karakter, serta mencocokkan konfirmasi. Password diubah menjadi hash menggunakan `password_hash()` sebelum disimpan. Role tidak diambil dari form, melainkan ditetapkan otomatis sebagai `user`.

### `module/auth/login.php`
Mengambil akun berdasarkan email melalui `findUserByEmail()`. Password yang dikirim pengguna diperiksa menggunakan `password_verify()`. Jika benar, session ID diperbarui menggunakan `session_regenerate_id(true)`, lalu data identitas yang diperlukan disimpan ke session. Password dan password hash tidak dimasukkan ke session.

### `module/dashboard/index.php`
Menampilkan informasi pengguna yang sedang login. Data nama, email, dan role dibaca dari session. Route ini dilindungi oleh pemeriksaan login di front controller.

### `module/auth/logout.php`
Mengosongkan data session, menghapus cookie session apabila cookie digunakan, lalu menjalankan `session_destroy()`. Setelah itu pengguna diarahkan ke halaman login.

### `template/sidebar.php`
Menu ditampilkan berdasarkan status login. Pengunjung melihat menu Login dan Registrasi. Pengguna yang sudah login melihat Dashboard, Profil, dan menu pengelolaan. Admin juga melihat menu Kelola Pengguna. Penyembunyian menu hanya untuk tampilan; keamanan tetap dilakukan di sisi server melalui router.

### `module/profile/` dan `module/admin/`
Halaman profil menampilkan data session. Halaman admin hanya dapat diakses role `admin` dan dapat mengubah role akun. Form registrasi publik tidak menyediakan pilihan admin.

## 7. Alur kerja autentikasi

1. Pengunjung membuka halaman registrasi dan mengisi data.
2. Server memvalidasi input dan memeriksa email.
3. Password di-hash, kemudian akun disimpan dengan role `user`.
4. Pengguna membuka halaman login dan memasukkan email serta password.
5. Sistem mencari akun dan memeriksa kecocokan password hash.
6. Jika benar, session ID diregenerasi dan data pengguna disimpan ke session.
7. Pengguna diarahkan ke dashboard.
8. Saat membuka route terlindungi, router memeriksa session.
9. Saat logout, session dan cookie session dihapus.

## 8. Pengujian

| No. | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka `/auth/register` | Form registrasi tampil |
| 2 | Kirim nama/email kosong atau email salah | Validasi menolak data |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak |
| 4 | Konfirmasi password berbeda | Registrasi ditolak |
| 5 | Daftar dengan email yang sudah digunakan | Muncul pesan email terdaftar |
| 6 | Registrasi valid | Akun tersimpan dengan password hash |
| 7 | Login dengan password salah | Login ditolak dengan pesan umum |
| 8 | Login dengan data benar | Session dibuat dan dashboard terbuka |
| 9 | Buka dashboard tanpa login | Dialihkan ke login |
| 10 | Refresh dashboard | Status login tetap aktif |
| 11 | Logout lalu buka dashboard | Session berakhir dan akses ditolak |
| 12 | Buka route tidak terdaftar | Muncul 404 |
| 13 | User membuka `/admin/kelola` | Server menolak dengan 403 |
| 14 | Admin membuka `/admin/kelola` | Halaman pengelolaan tampil |

Untuk memeriksa hash, jalankan `SELECT id, email, password_hash, role FROM users;` di terminal MySQL. Pastikan nilai `password_hash` berupa hash dan bukan password yang diketik saat registrasi.

## 9. Membuat akun admin untuk pengujian

Registrasi publik selalu membuat role `user`. Untuk menguji fitur admin, ubah role salah satu akun melalui CMD:

```sql
USE lab10web;
UPDATE users SET role = 'admin' WHERE email = 'email-admin-yang-didaftarkan@example.com';
```

Ganti alamat email contoh tersebut dengan email akun uji milik sendiri. Logout, lalu login kembali agar nilai role terbaru masuk ke session. Jangan menambahkan pilihan admin pada form registrasi publik.

## 10. Pertanyaan dan jawaban bagian 15

**1. Apa perbedaan autentikasi dan otorisasi?**

Autentikasi adalah proses untuk memastikan identitas pengguna, misalnya dengan memeriksa email dan password ketika login. Otorisasi adalah proses menentukan hak akses setelah identitas pengguna diketahui. Contohnya, pengguna biasa hanya dapat mengakses fitur umum, sedangkan admin dapat membuka halaman pengelolaan pengguna.

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**

Password tidak boleh disimpan sebagai teks biasa karena siapa pun yang berhasil melihat isi database dapat mengetahui password pengguna secara langsung. Jika database bocor, akun pengguna juga dapat disalahgunakan. Oleh karena itu, aplikasi menyimpan password dalam bentuk hash menggunakan `password_hash()` sehingga password asli tidak disimpan di database.

**3. Apa perbedaan `password_hash()` dan `password_verify()`?**

`password_hash()` digunakan untuk mengubah password menjadi nilai hash sebelum disimpan ke database. Sementara itu, `password_verify()` digunakan untuk memeriksa apakah password yang dimasukkan saat login sesuai dengan hash yang tersimpan. Keduanya memiliki fungsi berbeda, yaitu membuat hash dan memverifikasi password.

**4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**

`session_start()` digunakan untuk memulai session atau melanjutkan session yang sudah ada. Dengan session, aplikasi dapat menyimpan informasi sementara pengguna di server, seperti ID, nama, email, dan role. Fungsi ini harus dipanggil sebelum HTML atau output dikirim karena PHP perlu mengirim atau membaca header session. Jika dipanggil setelah output, dapat muncul pesan `Headers already sent`.

**5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?**

Fungsi tersebut digunakan untuk membuat session ID baru setelah pengguna berhasil login dan menghapus session ID lama. Tujuannya untuk mengurangi risiko session fixation, yaitu kondisi ketika pihak lain mencoba memanfaatkan session ID yang sudah diketahui sebelum pengguna melakukan login.

**6. Data apa yang layak disimpan ke session?**

Data yang layak disimpan adalah informasi yang dibutuhkan aplikasi selama pengguna masih login, seperti ID pengguna, nama, email, dan role. Data tersebut digunakan untuk mengenali pengguna dan menentukan hak akses. Password asli maupun password hash tidak boleh disimpan ke dalam session.

**7. Mengapa route dashboard harus diperiksa di sisi server?**

Route dashboard harus diperiksa di sisi server agar pengguna yang belum login tidak dapat membuka halaman tersebut hanya dengan mengetik URL secara langsung. Pemeriksaan server memastikan bahwa setiap permintaan ke halaman terlindungi harus memiliki session login yang valid.

**8. Apa perbedaan menyembunyikan menu dan membatasi akses route?**

Menyembunyikan menu hanya mengatur tampilan navigasi agar pengguna tidak melihat menu yang tidak sesuai dengan hak aksesnya. Namun, pengguna masih dapat mencoba membuka alamat halaman secara langsung. Membatasi akses route dilakukan di server sehingga permintaan yang tidak memiliki izin benar-benar ditolak. Oleh karena itu, menyembunyikan menu saja tidak cukup untuk mengamankan aplikasi.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**

Role tidak boleh dipilih bebas karena pengguna dapat memilih role admin dan memperoleh hak akses yang seharusnya hanya dimiliki pengelola aplikasi. Hal ini dapat membahayakan keamanan data dan fitur aplikasi. Karena itu, sistem menetapkan role awal secara otomatis sebagai `user`, sedangkan perubahan menjadi admin dilakukan melalui proses yang memiliki hak akses khusus.

**10. Jelaskan alur login hingga dashboard ditampilkan.**

Pertama, pengguna membuka halaman login dan memasukkan email serta password. Data tersebut dikirim ke server menggunakan metode POST. Sistem mencari akun berdasarkan email melalui database. Setelah akun ditemukan, sistem memeriksa password menggunakan `password_verify()`. Jika password benar, session ID diperbarui menggunakan `session_regenerate_id(true)`, kemudian ID, nama, email, dan role pengguna disimpan ke dalam session. Selanjutnya, pengguna diarahkan ke dashboard. Ketika dashboard dibuka, router memeriksa session untuk memastikan pengguna sudah login. Jika session tersedia, dashboard ditampilkan. Jika tidak, pengguna diarahkan kembali ke halaman login.

## 11. Debugging dan solusi

| Kendala | Penyebab yang mungkin | Solusi |
|---|---|---|
| Headers already sent | Session atau redirect dipanggil setelah output | Letakkan `session_start()` di awal `index.php`, periksa spasi/BOM |
| Session tidak bertahan | Session tidak dimulai pada request | Pastikan front controller menjalankan `session_start()` |
| Class Auth not found | File tidak dimuat atau path salah | Periksa `require_once` dan penggunaan `__DIR__` |
| Login selalu gagal | Kolom hash tidak sesuai atau password salah | Periksa `password_hash` dan `password_verify` |
| Email duplikat | Email sudah terdaftar | Gunakan email berbeda dan indeks UNIQUE |
| Dashboard tetap terbuka setelah logout | Route tidak dilindungi atau session belum dihapus | Periksa `protectedRoutes` dan proses logout |
| 403 untuk semua akun | Role pada session/database tidak sesuai | Periksa kolom role, lalu login kembali |
| Route 404 | Whitelist atau URL rewrite belum sesuai | Periksa route, RewriteBase, mod_rewrite, dan PATH_INFO |

## 12. Dokumentasi screenshot

Screenshot harus diambil langsung dari proses pengerjaan di laptop. Simpan setiap gambar di folder `screenshots/` sesuai nama file yang tercantum pada [panduan screenshot](screenshots/README.md). README tersebut menyediakan tautan untuk setiap tahap, sehingga gambar dapat dibuka langsung dari repository setelah file screenshot dimasukkan.

## 13. Catatan keamanan dan batasan

Project ini dibuat untuk kebutuhan praktikum. Modul mencontohkan logout melalui route GET agar alurnya mudah dipahami. Untuk aplikasi produksi, tindakan yang mengubah data sebaiknya menggunakan POST dan token CSRF. Tambahkan juga pembatasan percobaan login, validasi yang lebih ketat, serta konfigurasi cookie session yang sesuai dengan lingkungan HTTPS.

## 14. Referensi

- Modul Praktikum 10 — PHP OOP dan Framework Modular.
- Modul Praktikum 11 — Autentikasi dan Manajemen Sesi PHP.
- PHP Manual — Sessions: https://www.php.net/manual/en/book.session.php
- PHP Manual — `password_hash()`: https://www.php.net/manual/en/function.password-hash.php
- PHP Manual — `password_verify()`: https://www.php.net/manual/en/function.password-verify.php
- PHP Manual — MySQLi Prepared Statements: https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php
- Nixon, R. (2021). *Learning PHP, MySQL & JavaScript* (6th ed.). O'Reilly Media.
