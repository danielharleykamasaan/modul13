# Paket Modul 11 — Laravel 13
Paket ini adalah overlay untuk project hasil Modul 10, bukan project Laravel baru.

## A. Persiapan
1. Salin folder `modul10` menjadi `modul11`.
2. Hapus folder `.git` hanya di dalam salinan `modul11`.
3. Buka folder `modul11` di VS Code.
4. Ekstrak paket ini, lalu salin isi folder `Modul11_Paket_Siap_Pasang` ke folder `modul11` dengan mempertahankan struktur.
5. Jangan mengganti `.env`, `vite.config.js`, `resources/sass/app.scss`, atau `resources/js/app.js`.

Jika `vendor` atau `node_modules` tidak ada:
```bash
composer install
npm install
```

## B. MySQL
1. Start MySQL dan Apache di XAMPP (Apache untuk phpMyAdmin).
2. Buka `http://localhost/phpmyadmin`, buat database `data_master`.
3. Atur `.env` (sesuaikan user/password MySQL):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=data_master
DB_USERNAME=root
DB_PASSWORD=
```
Pastikan tidak ada tanda `#` di depan baris DB_*.

## C. Migration dan seeder
Di terminal folder `modul11` (folder yang berisi `artisan`):
```bash
php artisan config:clear
php artisan migrate:fresh --seed
```
PERHATIAN: `migrate:fresh --seed` menghapus seluruh tabel dalam database yang dikonfigurasi. Gunakan hanya untuk database praktikum `data_master`.

Data awal: posisi FE, BE, SA dan karyawan Purnama, Adzanil, Berlian.

## D. Jalankan
Terminal 1:
```bash
npm run dev
```
Terminal 2:
```bash
php artisan serve
```
Buka `http://localhost:8000/`, `/employees`, `/employees/create`, dan `/employees/1`.

## E. Route
Gabungkan `routes/web.php.snippet` ke `routes/web.php` yang sudah ada. Jangan menimpa seluruh file. Pertahankan route `home` dan `profile` dari Modul 10. Pastikan hanya ada satu deklarasi resource employees:
```php
use App\Http\Controllers\EmployeeController;
Route::redirect('/', '/employees');
Route::resource('employees', EmployeeController::class);
```

## F. Cakupan
File paket mengikuti Bab 3–9: koneksi MySQL, migration, seeder, daftar, tambah, detail, hapus. Paket juga mengerjakan tugas Bab 11.1: fitur edit/update dan mengganti raw SQL pada index/create/show menjadi query builder. Validasi email unik sudah diterapkan.
Ambil screenshot kode dan browser sendiri untuk laporan; paket ini tidak membuat laporan PDF atau repository GitHub.
