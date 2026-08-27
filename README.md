# Website Pendataan Barang

Final project backend development untuk Bootcamp Calon Praetorian 2026. Aplikasi CRUD barang dengan Laravel, ada dua role: Admin yang mengelola data barang & kategori, dan User yang bisa belanja lalu cetak faktur.

## Fitur

- Login & Register (khusus role User)
- Admin bisa tambah, edit, hapus barang & kategori, lengkap dengan upload foto
- User bisa lihat katalog, masukkan barang ke keranjang, checkout, dan cetak faktur
- Validasi stok barang habis
- Middleware biar user biasa gak bisa masuk ke halaman admin

## Tech Stack

- Laravel
- MySQL
- Bootstrap 5

## Cara Menjalankan

1. Clone repo ini
```bash
   git clone <url-repo.git>
   cd final-project
```

2. Install dependency
```bash
   composer install
```

3. Copy `.env.example` jadi `.env`, lalu isi konfigurasi database (MySQL/XAMPP)
```bash
   cp .env.example .env
   php artisan key:generate
```

4. Buat database di phpMyAdmin sesuai nama yang ada di `.env` (`DB_DATABASE`)

5. Migrate & seed database
```bash
   php artisan migrate --seed
```

6. Link storage biar foto barang bisa muncul
```bash
   php artisan storage:link
```

7. Jalankan server
```bash
   php artisan serve
```

8. Buka `http://localhost:8000`

## Login

**Admin** (sudah dibuat otomatis lewat seeder)
- Email: `admin@gmail.com`
- Password: `admin123`

**User**
- Daftar sendiri lewat halaman Register