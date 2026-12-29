# Tugas 4: Audit Log, Dokumentasi API, dan Mutation Testing

## Identitas Mahasiswa

- **Nama:** Winda
- **NIM:** 24010110015

## 1. Audit Log

API mencatat aktivitas perubahan data pada tiga entitas, yaitu Province, City, dan District.

Aktivitas yang dicatat meliputi:

| Aktivitas | Keterangan |
|---|---|
| `created` | Mencatat ketika data baru ditambahkan. |
| `updated` | Mencatat ketika data diperbarui. |
| `deleted` | Mencatat ketika data dihapus. |
| `restored` | Mencatat ketika data yang telah dihapus dipulihkan. |

Audit log disimpan dalam format JSON pada folder `storage/logs/` menggunakan channel `audit`.

Informasi yang dicatat meliputi:
- Jenis aktivitas.
- ID pengguna yang melakukan perubahan.
- Jenis dan ID data yang diubah.
- Nilai sebelum perubahan.
- Nilai setelah perubahan.

Perubahan hanya dicatat pada field yang mengalami perubahan. Field seperti `id`, `created_at`, `updated_at`, dan `deleted_at` tidak dimasukkan sebagai perubahan data.

Permintaan yang ditolak, seperti HTTP `401`, `403`, `404`, `409`, dan `422`, tidak menghasilkan audit log. Proses restore juga hanya menghasilkan satu catatan aktivitas `restored`.

## 2. Contoh Audit Log

Berikut satu baris log aktual aktivitas pembaruan data City yang diambil dari file log komputer:

```json
{"message":"city.updated","context":{"user_id":3,"id":1,"changes":{"name":{"old":"Mataram","new":"Kota Mataram Baru"}}},"level":200,"level_name":"INFO","channel":"testing","datetime":"2026-12-29T15:55:36.656670+00:00","extra":{"request_id":"384db660-4779-4334-a4d5-e2c2e4bfe298"}}
```

Log tersebut menunjukkan perubahan nama City dari `Mataram` menjadi `Kota Mataram Baru`. Informasi pengguna, ID data, serta nilai sebelum dan sesudah perubahan tercatat dalam format JSON.

## 3. Dokumentasi API

Dokumentasi API dibuat menggunakan Scramble untuk menampilkan informasi endpoint, parameter, serta respons API.

| Keterangan | Detail |
|---|---|
| Library | Scramble |
| URL dokumentasi | `/docs/api` |
| Format spesifikasi | OpenAPI JSON |
| File spesifikasi | `api.json` |

Dokumentasi dapat diakses melalui:

`http://127.0.0.1:8000/docs/api`

File `api.json` merupakan spesifikasi OpenAPI hasil export dokumentasi dan disertakan dalam repository.

## 4. Pengujian Otomatis

Pengujian otomatis dilakukan menggunakan PHPUnit melalui perintah:

```bash
php artisan test
```

Hasil pengujian terakhir:

**31 tests passed (146 assertions).**

Pengujian mencakup:
- Audit log pada Province, City, dan District.
- Aktivitas tambah, ubah, hapus, dan restore data.
- Autentikasi JWT.
- Hak akses berdasarkan peran pengguna.
- Penolakan penghapusan Province yang masih memiliki City.
- Penolakan penghapusan City yang masih memiliki District.
- Perlindungan endpoint dari akses tanpa token.
- Tidak adanya audit log pada permintaan yang ditolak.

## 5. Mutation Testing

Mutation testing dilakukan untuk memastikan pengujian otomatis mampu mendeteksi perubahan kode yang menyebabkan fitur tidak berjalan sesuai ketentuan.

Daftar mutasi yang diuji:

| Mutasi | Perubahan Kode | Pengujian yang Mendeteksi |
|---|---|---|
| M1 | Menghapus middleware `can:manage-regions` | Pengujian hak akses penulisan City dan District gagal. |
| M2 | Menghapus middleware `can:restore-regions` | Pengujian hak akses restore City dan District gagal. |
| M3 | Mengubah status HTTP `409` menjadi `400` | Pengujian konflik penghapusan gagal. |
| M4 | Menghapus middleware `auth:api` dari route | Pengujian autentikasi endpoint gagal. |
| M5 | Mengganti `Log::channel('audit')` dengan channel `null` | Pengujian pencatatan audit log gagal. |

Setiap mutasi diterapkan secara terpisah, kemudian pengujian dijalankan menggunakan:

```bash
php artisan test
```

Mutasi dinyatakan terdeteksi apabila pengujian yang berkaitan gagal setelah perubahan kode diterapkan. Setelah pengujian mutasi selesai, kode dikembalikan ke kondisi normal dan seluruh pengujian dijalankan kembali.

**Hasil: M1, M2, M3, M4, dan M5 berhasil terdeteksi.**

## 6. Hasil Pengujian

Berdasarkan pengujian terakhir setelah kode dikembalikan ke kondisi normal, seluruh test berhasil dijalankan dengan hasil:

| Keterangan | Hasil |
|---|---:|
| Total pengujian | 31 |
| Assertions | 146 |
| Test berhasil | 31 |
| Test gagal | 0 |

## 7. Bukti Pengerjaan

Bukti yang disertakan dalam dokumentasi tugas:

1. Screenshot terminal hasil menjalankan `php artisan test` dengan seluruh test berhasil.
2. Satu baris audit log JSON `city.updated` yang diambil dari komputer.
3. File `api.json` hasil export dokumentasi OpenAPI.
4. Screenshot halaman dokumentasi API Scramble pada `/docs/api`.

## 8. Kesimpulan

Pada Tugas 4, API telah dilengkapi dengan fitur audit log untuk mencatat aktivitas perubahan data Province, City, dan District. Dokumentasi API dibuat menggunakan Scramble dan spesifikasi OpenAPI diekspor ke dalam file `api.json`.

Pengujian otomatis mencakup audit log, autentikasi, hak akses, restore data, serta penanganan konflik penghapusan. Mutation testing juga berhasil mendeteksi kelima mutasi yang diuji.

Hasil pengujian terakhir menunjukkan **31 tests passed dengan 146 assertions**.