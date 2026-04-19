# 🍟 Jajanan Store API

Backend API sederhana untuk toko jajanan berbasis **Laravel** dengan penyimpanan data menggunakan **mock JSON** (tanpa database).

> **UTP TIS — Pemrograman Berbasis Framework**
> Nama : Gantang Satria Yudha & Rafie Ramadhan Al Aziz Zein
> NIM  : 245150701111023
> Deadline: 19 April 2026

---

## 📋 Daftar Isi

- [Teknologi](#teknologi)
- [Cara Instalasi](#cara-instalasi)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Struktur Project](#struktur-project)
- [Endpoint API](#endpoint-api)
- [Contoh Request & Response](#contoh-request--response)
- [Error Handling](#error-handling)
- [Dokumentasi Swagger](#dokumentasi-swagger)

---

## 🛠️ Teknologi

- PHP >= 8.1
- Laravel 11.x
- File JSON sebagai mock database (`storage/app/private/products.json`)
- L5-Swagger (darkaonline/l5-swagger) untuk dokumentasi OpenAPI 3.0

---

## ⚙️ Cara Instalasi

**1. Clone repository**
```bash
git clone https://github.com/username/245150701111023-SefinaAyudiaSyauqi-utptis.git
cd 245150701111023-SefinaAyudiaSyauqi-utptis
```

**2. Install dependencies**
```bash
composer install
```

**3. Setup file environment**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Buat file api.php (Laravel 11)**
```bash
php artisan install:api
```

**5. Install L5-Swagger**
```bash
composer require darkaonline/l5-swagger
php artisan vendor:publish --provider "L5Swagger\L5SwaggerServiceProvider"
composer require doctrine/annotations
```

**6. Generate dokumentasi Swagger**
```bash
php artisan optimize:clear
php artisan l5-swagger:generate
```

---

## ▶️ Menjalankan Aplikasi

```bash
php artisan serve
```

Server berjalan di: `http://localhost:8000`
Base URL API: `http://localhost:8000/api`
Swagger UI: `http://localhost:8000/api/documentation`

---

## 📁 Struktur Project

```
245150701111023-SefinaAyudiaSyauqi-utptis/
├── app/
│   └── Http/
│       └── Controllers/
│           └── ProductController.php   ← Controller utama + anotasi Swagger
├── routes/
│   └── api.php                         ← Definisi semua route API
├── storage/
│   └── app/
│       └── private/
│           └── products.json           ← Mock database
└── storage/
    └── api-docs/
        └── api-docs.json               ← File Swagger (auto-generated)
```

---

## 📌 Endpoint API

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/products` | Tampilkan semua produk |
| GET | `/api/products/{id}` | Tampilkan produk berdasarkan ID |
| POST | `/api/products` | Buat produk baru |
| PUT | `/api/products/{id}` | Update seluruh data produk |
| PATCH | `/api/products/{id}` | Update sebagian data produk |
| DELETE | `/api/products/{id}` | Hapus produk |

---

## 📨 Contoh Request & Response

### GET /api/products
Menampilkan semua produk.

**Response (200 OK)**
```json
{
    "status": "success",
    "message": "Data berhasil diambil",
    "total": 4,
    "data": [
        {
            "id": 1,
            "nama_produk": "Keripik Pisang Coklat",
            "harga": 18000,
            "stok": 40,
            "kategori": "Keripik",
            "rating": 4.5,
            "created_at": "2026-04-01T10:00:00Z",
            "updated_at": "2026-04-01T10:00:00Z"
        }
    ]
}
```

---

### GET /api/products/{id}
Menampilkan satu produk berdasarkan ID.

**Response (200 OK)**
```json
{
    "status": "success",
    "message": "Data berhasil diambil",
    "data": {
        "id": 1,
        "nama_produk": "Keripik Pisang Coklat",
        "harga": 18000,
        "stok": 40,
        "kategori": "Keripik",
        "rating": 4.5,
        "created_at": "2026-04-01T10:00:00Z",
        "updated_at": "2026-04-01T10:00:00Z"
    }
}
```

**Response (404 Not Found)**
```json
{
    "status": "error",
    "message": "Produk dengan ID 99 tidak ditemukan"
}
```

---

### POST /api/products
Membuat produk baru. Semua field wajib diisi.

**Request Body**
```json
{
    "nama_produk": "Cireng Isi Keju",
    "harga": 10000,
    "stok": 45,
    "kategori": "Gorengan Kering",
    "rating": 4.6
}
```

**Response (201 Created)**
```json
{
    "status": "success",
    "message": "Produk berhasil dibuat",
    "data": {
        "id": 5,
        "nama_produk": "Cireng Isi Keju",
        "harga": 10000,
        "stok": 45,
        "kategori": "Gorengan Kering",
        "rating": 4.6,
        "created_at": "2026-04-19T10:00:00Z",
        "updated_at": "2026-04-19T10:00:00Z"
    }
}
```

---

### PUT /api/products/{id}
Mengganti **seluruh** data produk. Semua field wajib dikirimkan.

**Request Body**
```json
{
    "nama_produk": "Keripik Pisang Coklat Premium",
    "harga": 22000,
    "stok": 35,
    "kategori": "Keripik",
    "rating": 4.8
}
```

**Response (200 OK)**
```json
{
    "status": "success",
    "message": "Produk berhasil diupdate (seluruh data)",
    "data": {
        "id": 1,
        "nama_produk": "Keripik Pisang Coklat Premium",
        "harga": 22000,
        "stok": 35,
        "kategori": "Keripik",
        "rating": 4.8,
        "created_at": "2026-04-01T10:00:00Z",
        "updated_at": "2026-04-19T10:00:00Z"
    }
}
```

---

### PATCH /api/products/{id}
Mengubah **sebagian** data produk. Hanya field yang ingin diubah yang perlu dikirimkan.

**Request Body (contoh: hanya update harga)**
```json
{
    "harga": 20000
}
```

**Response (200 OK)**
```json
{
    "status": "success",
    "message": "Produk berhasil diupdate (sebagian data)",
    "data": {
        "id": 1,
        "nama_produk": "Keripik Pisang Coklat",
        "harga": 20000,
        "stok": 40,
        "kategori": "Keripik",
        "rating": 4.5,
        "created_at": "2026-04-01T10:00:00Z",
        "updated_at": "2026-04-19T10:00:00Z"
    }
}
```

---

### DELETE /api/products/{id}
Menghapus produk berdasarkan ID.

**Response (200 OK)**
```json
{
    "status": "success",
    "message": "Produk dengan ID 2 berhasil dihapus",
    "data": {
        "id": 2,
        "nama_produk": "Basreng Pedas Daun Jeruk",
        "harga": 15000,
        "stok": 60,
        "kategori": "Gorengan Kering",
        "rating": 4.7,
        "created_at": "2026-04-02T10:00:00Z",
        "updated_at": "2026-04-02T10:00:00Z"
    }
}
```

---

## ⚠️ Error Handling

### Validasi Gagal (422)

```json
{
    "status": "error",
    "message": "Validasi gagal",
    "errors": {
        "nama_produk": ["Nama produk wajib diisi."],
        "harga": ["Harga wajib diisi."],
        "rating": ["Rating maksimal 5."]
    }
}
```

### Aturan Validasi

| Field | Aturan |
|-------|--------|
| `nama_produk` | Wajib, string, min 2 karakter, max 255 karakter |
| `harga` | Wajib, angka, minimal 0 |
| `stok` | Wajib, bilangan bulat, minimal 0 |
| `kategori` | Wajib, string, max 100 karakter |
| `rating` | Wajib, angka, minimal 0, maksimal 5 |

### HTTP Status Code

| Kode | Keterangan |
|------|------------|
| 200 | OK — request berhasil |
| 201 | Created — produk baru berhasil dibuat |
| 404 | Not Found — produk tidak ditemukan |
| 422 | Unprocessable Entity — validasi gagal |

---

## 📄 Dokumentasi Swagger

Dokumentasi API dibuat menggunakan **L5-Swagger** (OpenAPI 3.0) dengan anotasi langsung di `ProductController.php`.

**Cara membuka Swagger UI:**

1. Pastikan server sudah berjalan (`php artisan serve`)
2. Buka browser dan akses:

```
http://localhost:8000/api/documentation
```

**Cara generate ulang dokumentasi** (jika ada perubahan di controller):
```bash
php artisan optimize:clear
php artisan l5-swagger:generate
```

---

## 📝 Lisensi

Project ini dibuat untuk keperluan akademik UTP mata kuliah TIS.
**Dilarang melakukan plagiasi.**