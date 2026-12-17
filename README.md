# Sistem Manajemen Percetakan & Digital Printing

Aplikasi web berbasis Laravel yang menerapkan 14 konsep Pemrograman Berorientasi Objek (PBO) untuk mengelola pemesanan percetakan (Offset, Digital Printing, dan Large Format), kalkulasi biaya otomatis berbasis dimensi dan bahan baku, manajemen stok, hingga pelacakan status produksi.

## Identitas Mahasiswa
- **Nama:** Anisa Herviana
- **NPM:** 2025606601042
- **Kelas:** PBO - B
- **Program Studi:** S1 Sistem dan Teknologi Informasi — Fakultas Ilmu Komputer, Universitas Muhammadiyah Pringsewu

## 🛠️ Teknologi yang Digunakan
* **Bahasa Pemrograman:** PHP `^8.2`
* **Framework:** Laravel `^12.0`
* **Database:** MySQL (`db_percetakan`)
* **Testing Framework:** PHPUnit `^11.5.50`
* **Frontend:** Blade Templating Engine, HTML5, CSS3, Bootstrap

## Daftar Fitur Aplikasi
1. Autentikasi (Login, Register, Logout) & Hak Akses 2 Role (`admin` dan `user`).
2. Dashboard Statistik Real-Time (Total Order, Omzet Lunas, Produksi Berjalan, Peringatan Stok Menipis).
3. CRUD Master Data & Transaksi (Kategori Cetak, Bahan Kertas/Roll, Produk Cetak, Pesanan & Item Cetak).
4. **Fitur Pembeda (Unik):** Kalkulator Biaya Cetak Otomatis berbasis Polymorphism (menghitung luas P x L untuk spanduk, biaya plat & diskon grosir untuk cetak offset, serta finishing).
5. Validasi Stok Bahan Otomatis menggunakan Custom Exception.
6. Pencarian Kode Invoice, Filter Status Produksi, Cetak Nota Invoice, dan Laporan Omzet Admin.

## Pemetaan Implementasi 14 Materi PBO
| No. | Konsep PBO | Implementasi & Letak File |
| :--- | :--- | :--- |
| 1–2 | Class & Object | `app/Domain/PrintJob.php`, `OffsetPrint.php`, `LargeFormatPrint.php`, `DigitalSheetPrint.php`, `app/Services/OrderPricingService.php` |
| 3 | Property & Method | Atribut `$quantity`, `$materialPricePerUnit` dan method `calculateTotalCost()`, `getCostBreakdown()` |
| 4 | Constructor | `__construct()` pada `PrintJob` dan seluruh child class untuk inisialisasi spesifikasi cetak |
| 5 | Encapsulation | Modifier `private $taxRate` dan `protected $quantity` disertai getter/setter (`setDiscount()`, `getDiscount()`) |
| 6 | Inheritance | `OffsetPrint`, `LargeFormatPrint`, dan `DigitalSheetPrint` mewarisi (`extends`) `PrintJob` |
| 7 | Polymorphism | Overriding `calculateBaseProductionCost()` dan `estimateProductionDays()` dengan rumus berbeda tiap jenis cetak |
| 8 | Abstraction | `abstract class PrintJob` dengan `abstract public function calculateBaseProductionCost()` |
| 9 | Interface | `app/Interfaces/CostEstimatorInterface.php` diimplementasikan oleh `PrintJob` |
| 10 | Static, Final, & Trait | `static convertCmToMeter()` di `PrintJob`, `final class InvoiceReceipt`, dan `trait FormatsCurrency` |
| 11 | Exception Handling | `InsufficientMaterialStockException` & `InvalidPrintDimensionException` ditangkap `try-catch` di `OrderController` |
| 12 | Relasi Objek & DB | 6 Tabel (`users`, `print_categories`, `paper_materials`, `print_products`, `orders`, `order_items`) via Eloquent ORM |
| 13 | MVC & Service Layer | Pemisahan logika kalkulasi PBO di `OrderPricingService` dari `OrderController` dan Blade View |
| 14 | Testing & Publikasi | Unit test pada `tests/Unit/PrintJobTest.php`, riwayat commit bertahap, dan video demo |

## Panduan Instalasi
1. `git clone https://github.com/username/pbo-laravel-04-percetakan.git`
2. `cd pbo-laravel-04-percetakan && composer install && npm install && npm run build`
3. `cp .env.example .env && php artisan key:generate`
4. Atur nama database di `.env`, lalu jalankan: `php artisan migrate:fresh --seed`
5. Jalankan server: `php artisan serve`

## Video Demonstrasi
https://youtu.be/6RwBqoiZw5w?is=SSBsUwjzrHn2W8qf
