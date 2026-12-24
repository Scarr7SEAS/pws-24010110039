# Tugas 1 & 2 — Pemrograman Web Service (REST API Wilayah)

REST API Wilayah (Province, City, dan District) menggunakan Laravel 13.

## Identitas Mahasiswa

- **Nama:** Madzakirat Akbar Ayubi
- **NIM:** 24010110039

## Perhitungan Nomor Provinsi (Bagian A)

Rumus:
`Nomor provinsi = (dua digit terakhir NIM mod 38) + 1`

Perhitungan untuk NIM **24010110039**:
- Dua digit terakhir NIM = `39`
- `39 mod 38 = 1`
- `1 + 1 = 2`

Hasil:
- **Nomor Provinsi:** `2`
- **Provinsi:** Sumatera Utara
- **Kode Wilayah Kemendagri:** `12` (kode seeder: `SUMUT`)

Data wilayah yang di-seed:
- **Cities (4):** Kota Medan (`12.71`), Kota Binjai (`12.75`), Kabupaten Deli Serdang (`12.07`), Kabupaten Tapanuli Tengah (`12.01`)
- **Districts (8):** Medan Kota (`12.71.01`), Medan Sunggal (`12.71.02`), Binjai Utara (`12.75.01`), Binjai Kota (`12.75.02`), Gunung Meriah (`12.07.01`), Tanjung Morawa (`12.07.02`), Barus (`12.01.01`), Sorkam (`12.01.02`)

## Daftar Endpoint API

Semua endpoint menggunakan prefix `/api` dan header `Accept: application/json`.

### Endpoint City

| Method | URL | Keterangan | Status |
|---|---|---|---|
| `GET` | `/api/cities` | Daftar kota (paginasi 10 per halaman, urut `code`) | `200` |
| `GET` | `/api/provinces/{province}/cities` | Daftar kota pada satu provinsi (paginasi 10, urut `code`) | `200` / `404` |
| `GET` | `/api/cities/{city}` | Detail kota beserta data induk (`province`) | `200` / `404` |
| `POST` | `/api/cities` | Tambah kota baru | `201` / `422` |
| `PUT` | `/api/cities/{city}` | Ubah data kota (wajib mengirim seluruh field) | `200` / `422` |
| `PATCH` | `/api/cities/{city}` | Ubah sebagian data kota | `200` / `422` |
| `DELETE` | `/api/cities/{city}` | Hapus kota (soft delete; ditolak `409` jika masih punya district) | `204` / `409` |

### Endpoint District

| Method | URL | Keterangan | Status |
|---|---|---|---|
| `GET` | `/api/districts` | Daftar kecamatan (paginasi 10 per halaman, urut `code`) | `200` |
| `GET` | `/api/cities/{city}/districts` | Daftar kecamatan pada satu kota (paginasi 10, urut `code`) | `200` / `404` |
| `GET` | `/api/districts/{district}` | Detail kecamatan beserta data induk (`city`) | `200` / `404` |
| `POST` | `/api/districts` | Tambah kecamatan baru | `201` / `422` |
| `PUT` | `/api/districts/{district}` | Ubah data kecamatan (wajib mengirim seluruh field) | `200` / `422` |
| `PATCH` | `/api/districts/{district}` | Ubah sebagian data kecamatan | `200` / `422` |
| `DELETE` | `/api/districts/{district}` | Hapus kecamatan (soft delete) | `204` |

*(Catatan: `DELETE /api/provinces/{province}` juga mengembalikan status `409` jika provinsi masih memiliki data kota.)*

## Cara Menjalankan Project

```bash
composer install
cp .env.example .env
php artisan key:generate
# Sesuaikan konfigurasi database di .env (webservice-laravel)
php artisan migrate:fresh --seed
php artisan serve
```

---

# Tugas 3 — Autentikasi JWT, Hak Akses Berbasis Peran, dan Restore

## Tabel Hak Akses Endpoint

| Endpoint | Tanpa Token | `user` | `operator` | `admin` |
|---|---|---|---|---|
| `GET` semua endpoint `provinces`, `cities`, `districts` (termasuk route berjenjang) | `401` | `200` | `200` | `200` |
| `POST`, `PUT`, `PATCH`, `DELETE /api/provinces` | `401` | `403` | `403` | Diizinkan |
| `POST`, `PUT`, `PATCH`, `DELETE /api/cities` dan `/api/districts` | `401` | `403` | Diizinkan | Diizinkan |
| `POST /api/cities/{id}/restore` dan `/api/districts/{id}/restore` | `401` | `403` | `403` | Diizinkan |

## Contoh Respons Restore

### Berhasil (`200 OK`) — `POST /api/cities/5/restore`

```json
{
    "data": {
        "id": 5,
        "province_id": 3,
        "code": "99.99",
        "name": "Kota Uji",
        "created_at": "2026-12-24T09:10:00.000000Z",
        "updated_at": "2026-12-24T09:10:30.000000Z"
    }
}
```

### Ditolak karena Induk Terhapus (`409 Conflict`) — `POST /api/cities/{id}/restore`

```json
{
    "message": "Province is deleted."
}
```
