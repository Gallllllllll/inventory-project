# Sistem Inventaris dan Peminjaman Alat Laboratorium Komputer PTIK UNS

Aplikasi web untuk mengelola inventaris alat laboratorium, kategori, lokasi, dan (tahap UAS) peminjaman dan pengembalian alat.

## Teknologi
- Laravel 13, PHP 8.2+
- MySQL
- Blade + Bootstrap 5 (CDN)
- Spatie Laravel Permission (role)
- Git: SourceTree + Gitflow

## Anggota Kelompok
| Nama | NIM | Tanggung jawab |
|---|---|---|
| Alfia Nur Ihsani | K3523009 | Ketua |
| Galih Ananias | K3523025 | Setup proyek, CRUD kategori, lokasi, inventaris, Spatie |

## Instalasi
1. Clone repositori:
   ```bash
   git clone https://github.com/Gallllllllll/inventory-project.git
   cd inventory-project
   ```
2. Instal dependensi:
   ```bash
   composer install
   ```
3. Salin konfigurasi dan buat key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL `inventory_ptik`, lalu atur `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=inventory_ptik
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```
   Buka http://127.0.0.1:8000

## Akun Awal (hanya untuk pengembangan)
| Role | Email | Password |
|---|---|---|
| admin | admin@ptik.test | password |
| aslab | aslab@ptik.test | password |

## Fitur Tahap UTS
- CRUD kategori, lokasi, dan inventaris
- Relasi inventaris dengan kategori dan lokasi
- Atribut kondisi alat (Baik, Rusak Ringan, Rusak Berat, Dalam Perbaikan)
- Validasi dengan Form Request
- Pencarian inventaris berdasarkan kode, nama, dan kategori
- Konfigurasi awal Spatie dan seeder role

## Alur Git
`main` (stabil) ← `develop` (integrasi) ← `feature/*`. Semua fitur dikerjakan di branch feature lalu di-merge ke `develop` lewat Git Flow di SourceTree.