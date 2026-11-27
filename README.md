# Brawchandise

Toko online merchandise bertema Universitas Brawijaya. Laravel 12, MySQL, Tailwind CSS v4.

## Menjalankan secara lokal

1. `composer install` dan `npm install`
2. `copy .env.example .env`, lalu `php artisan key:generate`
3. Buat database MySQL, isi `DB_*` di `.env`
4. `php artisan migrate --seed`
5. `php artisan storage:link`
6. `npm run dev` (terminal 1) dan `php artisan serve` (terminal 2)

Akun demo (hanya untuk pengembangan): admin@brawchandise.test / password