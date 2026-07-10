# Sistem Radio MAGTAS FM

Proyek ini adalah starter sistem informasi radio streaming berbasis Laravel 11/12, PHP 8.x, MySQL, XAMPP, dan VS Code. Fitur utama:

- Beranda radio responsif dengan desain dominan biru dan aksen kuning.
- Player streaming radio dari URL `.env`.
- Jadwal siaran dinamis dari database.
- Request lagu dan live chat.
- Berita terbaru dan galeri kegiatan.
- Login admin sederhana dan dashboard monitoring.

## Cara Menjalankan di Windows 11 + XAMPP

1. Install XAMPP dengan PHP 8.2 atau lebih baru.
2. Install Composer dari `https://getcomposer.org/download/`.
3. Ekstrak folder proyek ini ke lokasi kerja, misalnya `C:\xampp\htdocs\radio-magtas-fm`.
4. Buka XAMPP Control Panel, lalu start `Apache` dan `MySQL`.
5. Buka `http://localhost/phpmyadmin`, buat database baru bernama `radio_magtas_fm`.
6. Buka folder proyek di VS Code.
7. Jalankan perintah berikut di terminal VS Code:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

8. Buka aplikasi di browser:

```text
http://127.0.0.1:8000
```

## Login Admin

```text
URL      : http://127.0.0.1:8000/login
Email    : admin@magtasfm.test
Password : password123
```

Email dan password admin bisa diganti di file `.env`:

```env
ADMIN_EMAIL=admin@magtasfm.test
ADMIN_PASSWORD=password123
```

## Mengganti URL Streaming

Ubah nilai ini di file `.env`:

```env
RADIO_STREAM_URL=https://stream.zeno.fm/0r0xa792kwzuv
```

Gunakan URL stream radio yang mendukung pemutaran langsung di browser.

## Struktur Penting

```text
app/Http/Controllers      Controller halaman, request lagu, chat, admin
app/Models                Model database
database/migrations       Struktur tabel MySQL
database/seeders          Data contoh jadwal, berita, galeri, chat
resources/views           Tampilan Blade
public/css/app.css        Desain responsif
public/js/app.js          Player dan tab jadwal
routes/web.php            Rute aplikasi
```

## Catatan

Folder `vendor/` tidak disertakan karena harus dibuat dengan `composer install`. Ini adalah cara standar proyek Laravel agar ukuran zip tetap kecil dan dependency sesuai komputer yang menjalankan.
