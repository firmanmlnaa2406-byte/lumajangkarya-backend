# LumajangKarya Backend

API katalog produk dan jasa UMKM Kabupaten Lumajang (Laravel + PostgreSQL).

## Menjalankan di komputer sendiri

1. `composer install`
2. `copy .env.example .env`
3. `php artisan key:generate`
4. Isi `DB_PORT` dan `DB_PASSWORD` di `.env`, lalu buat database `lumajangkarya` di pgAdmin
5. `php artisan migrate`
6. `php artisan db:seed --class=KategoriSeeder`
7. `php artisan db:seed --class=DataContohSeeder`
8. `php artisan storage:link`
9. `php artisan serve`

API berjalan di `http://127.0.0.1:8000/api`.

Ekstensi PHP yang harus aktif: `pdo_pgsql`, `pgsql`, `fileinfo`.