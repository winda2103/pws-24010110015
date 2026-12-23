## Identitas Mahasiswa

- **Nama: Winda**
- **NIM: 24010110015**

## Tugas 3: JWT dan Hak Akses

Peran pengguna: `admin`, `operator`, dan `user`. Semua endpoint City dan District memerlukan token JWT.

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | ✓ |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | ✓ | ✓ |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | ✓ |

Akun uji (dibuat oleh `php artisan migrate:fresh --seed`):

| Email | Password | Peran |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

### Contoh respons restore berhasil (200)

`POST /api/cities/5/restore` dengan token admin:

```json
{
    "data": {
        "id": 5,
        "province_id": 1,
        "code": "99.99",
        "name": "Kota Uji",
        "created_at": "2026-12-23T05:11:17.000000Z",
        "updated_at": "2026-12-23T05:23:35.000000Z"
    }
}
```

### Contoh respons restore ditolak (409)

`POST /api/cities/6/restore` dengan token admin, saat provinsinya sudah dihapus:

```json
{
    "message": "Province is deleted."
}
```

`POST /api/districts/9/restore` dengan token admin, saat kotanya sudah dihapus:

```json
{
    "message": "City is deleted."
}
```