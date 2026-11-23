# Setup awal Laravel - Manajemen Jadwal Guru

## 1. Buat proyek Laravel (sekali saja)
Di terminal, masuk ke folder htdocs lalu:

    cd C:\xampp\htdocs
    composer create-project laravel/laravel jadwal-guru
    cd jadwal-guru

## 2. Salin file dari folder ini ke proyek
Timpa/salin sesuai struktur foldernya:

    public/css/login.css
    resources/views/auth/login.blade.php
    resources/views/dashboard.blade.php
    app/Http/Controllers/AuthController.php
    app/Models/Admin.php
    database/migrations/2026_11_19_000000_create_admin_table.php
    database/seeders/AdminSeeder.php
    routes/web.php          (timpa file bawaan)

## 3. Edit file .env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=manajemen_jadwal_guru
    DB_USERNAME=root
    DB_PASSWORD=

    AUTH_MODEL=App\Models\Admin

(Tambahkan AUTH_MODEL di baris paling bawah. Kalau tidak jalan, buka
config/auth.php dan ganti User::class pada bagian 'providers' menjadi Admin::class.)

## 4. Jalankan migration + seeder
    php artisan migrate
    php artisan db:seed --class=AdminSeeder

## 5. Jalankan server
    php artisan serve

Buka http://127.0.0.1:8000
Login awal -> username: admin | password: admin123
(Ganti password ini nanti.)
