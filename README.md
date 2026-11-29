# Jasa Desain — Aplikasi PjBL Web Framework (Laravel)

Aplikasi pemesanan dan pengelolaan layanan jasa desain berbasis Laravel 13.

- **Tema:** Jasa Desain
- **NIM:** 2515323018

## Instalasi Singkat

1. Clone repositori dan masuk ke folder proyek.
2. Instal dependensi Composer:
   ```powershell
   composer install
   ```
3. Salin `.env.example` menjadi `.env`, sesuaikan konfigurasi database MySQL (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu buat application key:
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL kosong, lalu jalankan migrasi dan seeder akun admin:
   ```powershell
   php artisan migrate
   php artisan db:seed --class=AdminSeeder
   ```
   Akun admin default: `admin@pjbl.test` / `password`.
5. Jalankan server lokal:
   ```powershell
   php artisan serve
   ```
