# Sistem Manajemen Produksi Event & EO

Aplikasi web berbasis Laravel untuk membantu Event Organizer (EO) mengelola klien, acara, rundown, vendor, anggaran produksi, dan invoice. Sistem otomatis menghitung biaya vendor, menolak penambahan vendor yang melebihi anggaran, dan membuat invoice lengkap dengan margin keuntungan.

Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) x Laravel, tema nomor 02.

## Identitas Mahasiswa

|       |                      |
| ----- | -------------------- |
| Nama  | Nabila Anggita Pasha |
| NPM   | 2025606601035        |
| Kelas | STI B                |

## Teknologi yang Digunakan

- PHP 8.3
- Laravel 13
- MySQL (XAMPP)
- Laravel Breeze (autentikasi), Blade, Tailwind CSS, Vite
- PHPUnit (testing)

## Daftar Fitur

1. Autentikasi: login dan logout (Laravel Breeze)
2. Hak akses dua role: **Admin** (kelola semua data) dan **User** (hanya melihat)
3. Dashboard: statistik, ringkasan keuangan, event mendatang, peringatan anggaran
4. CRUD Klien, Vendor, Event, dan Rundown
5. Anggaran produksi per event dengan vendor Panggung, Katering, dan Dekorasi
6. Invoice otomatis dengan nomor unik dan margin keuntungan
7. Validasi input form dan aturan bisnis
8. Pencarian dan filter (klien, vendor, event, laporan)
9. Laporan rekap event dengan filter periode dan status, serta fitur cetak
10. UI responsif

**Fitur pembeda (unik):** _Budget Tracker + Auto Invoice_. Saat vendor ditambahkan ke event, biaya dihitung otomatis sesuai tipe vendor (polymorphism). Penambahan yang melebihi anggaran ditolak oleh `BudgetExceededException`. Dashboard memberi peringatan untuk event yang anggarannya terpakai 80% atau lebih, dan menampilkan keuntungan dari invoice yang sudah lunas.

## Pemetaan Implementasi 14 Materi PBO

| No  | Konsep                   | Penerapan                                                                                                                                                                                    | Lokasi                                                                                                   |
| --- | ------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| 1-2 | Class & Object           | Lebih dari 5 class buatan sendiri: `EventVendor`, `StageVendor`, `CateringVendor`, `DecorationVendor`, `FixedCostItem`, `BudgetCalculator`, `InvoiceGenerator`, `VendorFactory`, dan lainnya | `app/Domain/`, `app/Services/`, `app/Support/`                                                           |
| 3   | Property & Method        | Atribut `$name`, `$baseRate` dan method `getSummary()`, `calculateCost()`                                                                                                                    | `app/Domain/EventVendor.php`                                                                             |
| 4   | Constructor & Destructor | `__construct` pada semua class domain dan service, `__destruct` pada `BudgetCalculator` (menulis log)                                                                                        | `app/Domain/`, `app/Services/BudgetCalculator.php`                                                       |
| 5   | Encapsulation            | Property `protected` dan `private` dengan getter/setter, `setBaseRate()` menolak nilai negatif                                                                                               | `app/Domain/EventVendor.php`, `StageVendor.php`                                                          |
| 6   | Inheritance              | `EventVendor` diwarisi oleh `StageVendor`, `CateringVendor`, dan `DecorationVendor`                                                                                                          | `app/Domain/`                                                                                            |
| 7   | Polymorphism             | `calculateCost()` di-override: panggung per jam, katering per porsi, dekorasi per m²                                                                                                         | `app/Domain/StageVendor.php`, `CateringVendor.php`, `DecorationVendor.php`                               |
| 8   | Abstraction              | `abstract class EventVendor` dengan `abstract getType()` dan `calculateCost()`                                                                                                               | `app/Domain/EventVendor.php`                                                                             |
| 9   | Interface                | `BudgetCalculableInterface` diimplementasikan oleh `EventVendor` dan `FixedCostItem`                                                                                                         | `app/Interfaces/BudgetCalculableInterface.php`                                                           |
| 10  | Static, Final & Trait    | `final class CurrencyFormatter` dengan method `static rupiah()`, `VendorFactory::make()` (static), trait `HasInvoiceNumber` dipakai `InvoiceGenerator`                                       | `app/Support/CurrencyFormatter.php`, `app/Services/VendorFactory.php`, `app/Traits/HasInvoiceNumber.php` |
| 11  | Exception Handling       | Custom `BudgetExceededException`, ditangkap dengan `try-catch` di controller                                                                                                                 | `app/Exceptions/BudgetExceededException.php`, `app/Http/Controllers/BudgetController.php`                |
| 12  | Relasi Objek & Database  | 7 tabel dengan relasi Eloquent `hasMany` dan `belongsTo`                                                                                                                                     | `app/Models/`, `database/migrations/`                                                                    |
| 13  | MVC & Service Layer      | Logika bisnis dipisah ke service, controller tipis, tampilan di Blade                                                                                                                        | `app/Services/`, `app/Http/Controllers/`, `resources/views/`                                             |
| 14  | Testing & Publikasi      | Unit test dan feature test, commit bertahap, README, video demo                                                                                                                              | `tests/`, repository GitHub                                                                              |

## Panduan Instalasi dan Konfigurasi Database

Prasyarat: PHP 8.3 atau lebih baru, Composer, Node.js, Git, dan MySQL (misalnya XAMPP).

1. Clone repository:
    ```bash
    git clone https://github.com/nabila355/pbo-laravel-02-eventorganizer.git
    cd pbo-laravel-02-eventorganizer
    ```
2. Install dependensi:
    ```bash
    composer install
    npm install
    ```
3. Salin file environment dan buat application key:
    ```bash
    copy .env.example .env
    php artisan key:generate
    ```
4. Nyalakan **Apache dan MySQL** di XAMPP, lalu buka `http://localhost/phpmyadmin` dan buat database bernama `eventorganizer`.
5. Ubah bagian database di file `.env`:
    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=eventorganizer
    DB_USERNAME=root
    DB_PASSWORD=
    ```
6. Jalankan migrasi dan seeder:
    ```bash
    php artisan migrate
    php artisan db:seed
    ```
7. Build tampilan dan jalankan server:
    ```bash
    npm run build
    php artisan serve
    ```
8. Buka `http://127.0.0.1:8000`.

Akun bawaan dari seeder:

| Role  | Email                     | Password    |
| ----- | ------------------------- | ----------- |
| Admin | admin@eventorganizer.test | password123 |
| User  | user@eventorganizer.test  | password123 |

Menjalankan test:

```bash
php artisan test
```

## Screenshot Aplikasi

| Dashboard                                    | Data Vendor                            |
| -------------------------------------------- | -------------------------------------- |
| ![Dashboard](docs/screenshots/dashboard.png) | ![Vendor](docs/screenshots/vendor.png) |

| Detail Event dan Anggaran                  | Peringatan Anggaran Terlampaui           |
| ------------------------------------------ | ---------------------------------------- |
| ![Anggaran](docs/screenshots/anggaran.png) | ![Ditolak](docs/screenshots/ditolak.png) |

| Invoice                                  | Laporan                                  |
| ---------------------------------------- | ---------------------------------------- |
| ![Invoice](docs/screenshots/invoice.png) | ![Laporan](docs/screenshots/laporan.png) |

## Video Demonstrasi

Tautan YouTube: ISI_LINK_YOUTUBE_DISINI
