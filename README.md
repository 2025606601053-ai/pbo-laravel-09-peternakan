# Reyza's Farm — Sistem Manajemen Peternakan & Pakan Ternak (Laravel 9 OOP)

**Reyza's Farm** adalah aplikasi web manajemen peternakan berbasis **Laravel 9** yang dibangun untuk memenuhi Tugas Besar Praktikum **Pemrograman Berorientasi Objek (PBO)**. Aplikasi ini mengelola data kandang, populasi kelompok ternak, inventaris dan jadwal konsumsi pakan, riwayat vaksinasi, catatan penimbangan bobot, hingga pencatatan hasil panen dengan menerapkan struktur domain berorientasi objek serta riwayat pengembangan bertahap di GitHub.

---
LINK YOUTUBE PROJEK :https://youtu.be/xtaKeGQf0Zo
LINK GITHUB PROJEK :https://github.com/2025606601053-ai/pbo-laravel-09-peternakan

## Identitas Mahasiswa

* **Nama:** Reyza Hanafi
* **NPM:** 2025606601053
* **Kelas:** FILKOM B 2025
* **Repository GitHub:** `pbo-laravel-09-peternakan`

---

## Teknologi yang Digunakan

* **Bahasa Pemrograman:** PHP 8.2x
* **Framework:** Laravel 9.x
* **Database:** MySQL (XAMPP) / SQLite (Pengembangan & Pengujian Lokal)
* **Testing:** PHPUnit (`php artisan test`)
* **Version Control & Dokumentasi:** Git, GitHub, OBS Studio

---

## Fitur Utama & Dokumentasi Tampilan Aplikasi

### 1. Autentikasi & Halaman Login
![Halaman Login Reyza's Farm](screenshots/01-login.png)

Aplikasi dilengkapi sistem autentikasi berbasis *session* untuk membatasi akses ke modul operasional peternakan. Tersedia dua akun bawaan dari `FarmSeeder`, yaitu `admin@reyzasfarm.id` (peran `admin`) dan `peternak@reyzasfarm.id` (peran `staff`) dengan kata sandi `password123`.

### 2. Dashboard Ringkasan Peternakan
![Dashboard Reyza's Farm](screenshots/02-dashboard.png)

Halaman utama setelah pengguna berhasil masuk menampilkan ringkasan operasional peternakan secara menyeluruh, meliputi daftar kandang (`KDG-SAPI-01` dan `KDG-UNGGAS-01`), total populasi ternak, sisa stok pakan di gudang, serta hasil perhitungan kebutuhan pakan harian dan estimasi produksi harian dari masing-masing kelompok ternak.

### 3. Manajemen Kandang & Data Ternak (CRUD)
![Manajemen Data Ternak Reyza's Farm](screenshots/03-livestock-crud.png)

Mendukung pengelolaan data kandang (`Barn`) dan kelompok ternak (`LivestockRecord`) secara penuh (*Create, Read, Update, Delete*). Setiap kelompok ternak mencatat kode tag (`RF-SAPI-01`, `RF-UNGGAS-01`), relasi kandang, kategori domain (`DairyCattle` atau `PoultryFlock`), jumlah populasi, bobot awal, dan status aktif ternak.

### 4. Inventaris, Jadwal & Konsumsi Pakan
![Jadwal dan Konsumsi Pakan Reyza's Farm](screenshots/04-feed-schedule.png)

Mengelola stok bahan pakan pada `FeedInventory` (seperti *Rumput Gajah & Konsentrat* dan *Pelet Layer Protein Tinggi*) serta penjadwalan pemberian pakan melalui `FeedSchedule`. Saat konsumsi pakan dijalankan, sistem secara otomatis mengurangi stok pakan yang tersedia dan melempar *custom exception* apabila jumlah kebutuhan melebihi stok di inventaris.

### 5. Vaksinasi, Penimbangan Bobot & Hasil Panen
![Vaksinasi, Penimbangan Bobot, dan Panen Reyza's Farm](screenshots/05-health-weight-harvest.png)

Mencatat aktivitas pemeliharaan dan hasil produksi ternak secara terstruktur, meliputi riwayat pemberian vaksin beserta jadwal vaksin berikutnya (`Vaccination`), catatan perkembangan bobot rata-rata berkala (`WeightLog`), serta pencatatan hasil panen (`Harvest`) seperti susu maupun telur.

---

## Arsitektur PBO & Pengujian Otomatis

### 6. Pengujian Unit & Fitur (`php artisan test`)
![Hasil Pengujian PHPUnit Reyza's Farm](screenshots/06-unit-test.png)

Seluruh logika domain dan rute utama diverifikasi menggunakan PHPUnit melalui `FarmPboTest` (menguji perhitungan polimorfik kebutuhan pakan serta pengurangan stok dan pelemparan *exception* saat stok pakan tidak mencukupi) dan `ExampleTest` (memastikan rute utama mengarahkan pengguna ke `/dashboard`).

### 7. Struktur Folder Domain & OOP
![Struktur Folder Domain PBO Reyza's Farm](screenshots/07-oop-structure.png)

Kode berorientasi objek dipisahkan dari lapisan *controller* dan tampilan ke dalam folder khusus:
* `app/Domain/Livestock/` — Kelas abstrak/induk `Livestock` beserta kelas turunan `DairyCattle` dan `PoultryFlock` yang menerapkan *inheritance* dan *polymorphism*.
* `app/Interfaces/` & `app/Traits/` — Kontrak perilaku domain dan *trait* pendukung yang dapat digunakan ulang lintas kelas.
* `app/Exceptions/` — Penanganan kesalahan khusus domain peternakan (seperti validasi kecukupan stok pakan).
* `app/Services/` — Lapisan layanan bisnis untuk memproses transaksi pakan dan operasi peternakan.

---

## Panduan Instalasi & Menjalankan di Lokal

1. **Masuk ke folder proyek dan pasang dependensi:**
   ```powershell
   cd E:\tugaspbo\pbo-laravel-09-peternakan
   composer install