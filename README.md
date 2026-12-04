# NyawitSpot – Portal Berita

## 1. Nama Aplikasi

**NyawitSpot – Portal Berita**

## 2. Deskripsi Aplikasi

NyawitSpot adalah aplikasi portal berita berbasis web yang dikembangkan menggunakan Laravel. Aplikasi ini menyediakan fitur publikasi dan pengelolaan berita dengan sistem hak akses berdasarkan peran pengguna (*role-based access control*).

NyawitSpot memiliki tiga role utama, yaitu Admin, Writer, dan Reader. Setiap role memiliki hak akses dan fungsi yang berbeda.

### Fitur Utama

- **Admin**
  - Melihat dashboard dan statistik aplikasi.
  - Melihat data pengguna dan artikel.
  - Memoderasi artikel yang diajukan oleh writer.
  - Menerbitkan atau menolak artikel beserta alasan penolakan.
  - Memoderasi komentar pengguna.

- **Writer**
  - Mengelola artikel yang dibuat.
  - Mengajukan artikel untuk proses moderasi.
  - Memantau status publikasi artikel sesuai fitur yang tersedia.

- **Reader**
  - Melihat dan membaca berita yang telah diterbitkan.
  - Melihat informasi artikel dan kategori berita.
  - Mengirim komentar pada artikel setelah login.

Komentar yang dikirim reader dapat menunggu persetujuan admin sebelum ditampilkan kepada publik.

## 3. Teknologi yang Digunakan

- **Framework:** Laravel 13
- **Bahasa pemrograman:** PHP 8.4
- **Database:** MySQL
- **Web server lokal:** XAMPP
- **Frontend:** Blade, HTML, CSS
- **Dependency management:** Composer

## 4. Persyaratan Sistem

Pastikan perangkat telah memiliki:

1. PHP yang memenuhi persyaratan Laravel 13.
2. Composer.
3. MySQL atau MariaDB melalui XAMPP.
4. Git, jika proyek diambil melalui repository.
5. Browser web modern.

## 5. Langkah Instalasi

### 5.1. Siapkan Source Code

Buka terminal dan masuk ke direktori proyek.

Jika menggunakan Git:

```bash
git clone URL_REPOSITORY
cd web-berita-nyawitspot
```

Ganti `URL_REPOSITORY` dengan alamat repository proyek yang sebenarnya.

Jika source code sudah tersedia di komputer, cukup buka terminal pada folder utama proyek.

### 5.2. Instal Dependency

Jalankan:

```bash
composer install
```

Perintah ini memasang dependency PHP yang dibutuhkan aplikasi.

### 5.3. Konfigurasi Environment

Salin file environment contoh jika file `.env` belum tersedia.

Windows Command Prompt:

```bat
copy .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

Buka file `.env`, kemudian sesuaikan konfigurasi database:

```dotenv
APP_NAME=NyawitSpot
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nyawitspot
DB_USERNAME=root
DB_PASSWORD=
```

Konfigurasi di atas merupakan contoh untuk instalasi lokal XAMPP. Sesuaikan nama database, username, dan password dengan konfigurasi MySQL yang digunakan.

### 5.4. Buat Application Key

Jalankan:

```bash
php artisan key:generate
```

Perintah ini menghasilkan application key yang digunakan Laravel untuk kebutuhan enkripsi aplikasi.

### 5.5. Buat Database

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
3. Buat database bernama `nyawitspot`, atau gunakan nama lain sesuai konfigurasi `.env`.
4. Pastikan database yang dibuat sesuai dengan `DB_DATABASE`.

### 5.6. Jalankan Migration

Jalankan:

```bash
php artisan migrate
```

Migration digunakan untuk membuat struktur tabel database sesuai definisi migration pada proyek, termasuk tabel pengguna, artikel, kategori, komentar, dan tabel lain yang dibutuhkan.

**Catatan:** Jalankan perintah ini setelah konfigurasi database benar. Jangan menggunakan `php artisan migrate:fresh` pada database yang berisi data penting karena perintah tersebut akan menghapus tabel yang dikelola migration sebelum membuatnya kembali.

### 5.7. Jalankan Database Seeder

Jika proyek menyediakan seeder untuk data awal, jalankan:

```bash
php artisan db:seed
```

Seeder digunakan untuk memasukkan data awal yang telah didefinisikan dalam proyek, misalnya kategori berita atau akun pengguna untuk pengujian.

Jika ingin menjalankan migration dan seeder sekaligus pada database kosong:

```bash
php artisan migrate --seed
```

Pastikan seeder akun pengguna memang sudah dibuat dan berisi data yang sesuai sebelum mengandalkannya untuk login.

### 5.8. Buat Symbolic Link Storage

Jalankan:

```bash
php artisan storage:link
```

Perintah ini membuat tautan agar file yang disimpan pada disk publik Laravel, seperti gambar artikel, dapat diakses melalui direktori publik.

Jika symbolic link sudah tersedia, perintah ini mungkin tidak perlu dijalankan kembali.

### 5.9. Bersihkan Cache dan Jalankan Aplikasi

Jalankan:

```bash
php artisan optimize:clear
php artisan serve
```

Buka aplikasi melalui:

`http://127.0.0.1:8000`

## 6. Akun Login Contoh

Aplikasi menggunakan tiga role utama. Akun berikut merupakan format dokumentasi; **username dan password harus diisi berdasarkan akun yang benar-benar tersedia di database atau dibuat melalui seeder**.

| Role | Email contoh | Password |
|---|---|---|
| Admin | `admin@example.com` | Sesuaikan dengan akun seeder |
| Writer | `writer@example.com` | Sesuaikan dengan akun seeder |
| Reader | `reader@example.com` | Sesuaikan dengan akun seeder |

Akun contoh di atas tidak otomatis tersedia hanya dengan menjalankan migration. Akun dapat digunakan jika telah dibuat melalui seeder atau didaftarkan melalui mekanisme aplikasi yang sesuai.

Untuk keperluan pengujian, pastikan setiap akun memiliki role yang benar agar hak akses Admin, Writer, dan Reader dapat diuji secara terpisah.

## 7. Alur Penggunaan Aplikasi

1. Pengguna membuka portal NyawitSpot.
2. Reader membaca artikel yang telah dipublikasikan dan dapat mengirim komentar setelah login.
3. Writer membuat artikel dan mengajukannya untuk moderasi.
4. Admin meninjau artikel yang berstatus menunggu moderasi.
5. Admin dapat menerbitkan atau menolak artikel.
6. Admin juga dapat meninjau komentar yang menunggu moderasi.

## 8. Perintah Artisan yang Digunakan

| Perintah | Fungsi |
|---|---|
| `composer install` | Memasang dependency PHP |
| `php artisan key:generate` | Membuat application key |
| `php artisan migrate` | Menjalankan migration |
| `php artisan db:seed` | Menjalankan database seeder |
| `php artisan migrate --seed` | Menjalankan migration dan seeder |
| `php artisan storage:link` | Membuat symbolic link storage publik |
| `php artisan optimize:clear` | Membersihkan cache optimasi Laravel |
| `php artisan serve` | Menjalankan server pengembangan |

## 9. Catatan Pengembangan

- Jangan menyimpan password asli atau kredensial sensitif ke repository publik.
- Untuk deployment produksi, atur `APP_ENV=production` dan `APP_DEBUG=false`.
- Pastikan akun admin dibuat dengan password yang aman.
- Pastikan migration dan seeder sudah diuji sebelum dijalankan pada database produksi.

---

**NyawitSpot – Portal Berita**  
Dikembangkan sebagai proyek aplikasi web berbasis Laravel untuk pengelolaan berita, moderasi artikel, dan interaksi komentar pengguna.