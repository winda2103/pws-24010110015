# REST API Wilayah — City dan District

## Identitas Mahasiswa

- **Nama: Winda**
- **NIM: 24010110015**
- **Provinsi: Banten**

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM adalah **15**.

Rumus:

`(dua digit terakhir NIM mod 38) + 1`

Perhitungan:

`(15 mod 38) + 1 = 16`

Berdasarkan tabel provinsi pada soal, nomor 16 adalah **Banten**, dengan kode wilayah Kemendagri **36**.

## Deskripsi Project

Project ini merupakan REST API wilayah menggunakan Laravel 13 dan database MySQL `webservice-laravel`.

Project memiliki tiga entitas utama:
- Province
- City
- District

City berelasi dengan Province, sedangkan District berelasi dengan City.

## Daftar Endpoint City

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/cities` | Menampilkan semua City dengan pagination |
| GET | `/api/cities/{city}` | Menampilkan detail City beserta Province |
| GET | `/api/provinces/{province}/cities` | Menampilkan City berdasarkan Province |
| POST | `/api/cities` | Menambahkan City |
| PUT | `/api/cities/{city}` | Mengubah seluruh data City |
| PATCH | `/api/cities/{city}` | Mengubah sebagian data City |
| DELETE | `/api/cities/{city}` | Menghapus City secara soft delete |

## Daftar Endpoint District

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/districts` | Menampilkan semua District dengan pagination |
| GET | `/api/districts/{district}` | Menampilkan detail District beserta City |
| GET | `/api/cities/{city}/districts` | Menampilkan District berdasarkan City |
| POST | `/api/districts` | Menambahkan District |
| PUT | `/api/districts/{district}` | Mengubah seluruh data District |
| PATCH | `/api/districts/{district}` | Mengubah sebagian data District |
| DELETE | `/api/districts/{district}` | Menghapus District secara soft delete |

## Validasi dan Penghapusan

- `province_id` harus mengacu pada Province yang tersedia.
- `city_id` harus mengacu pada City yang tersedia.
- `code` wajib unik, berupa string, dan maksimal 10 karakter.
- `name` wajib berupa string dan maksimal 100 karakter.
- PUT wajib mengirimkan seluruh field.
- PATCH dapat mengirimkan sebagian field.
- Data induk yang masih memiliki data anak tidak dapat dihapus.
- Penghapusan data menggunakan soft delete.

## Menjalankan Project

1. Clone repository.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Sesuaikan konfigurasi database.
5. Jalankan `php artisan key:generate`.
6. Jalankan `php artisan migrate --seed`.
7. Jalankan server dengan `php artisan serve`.

Base URL API:

`http://127.0.0.1:8000`

Semua request API menggunakan header:

`Accept: application/json`
Project ini telah diuji menggunakan Postman.