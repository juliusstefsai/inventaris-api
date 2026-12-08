# Inventaris API - Laravel 13

REST API manajemen inventaris toko elektronik dengan CRUD kategori dan produk.

**Nama:** Julius Stefanus Saiban  
**Mata kuliah:** Pemrograman Web Lanjut

## Teknologi

- PHP 8.3–8.5, Laravel 13, Composer, SQLite, Postman, Git
- Relasi one-to-many: `categories.id` → `products.category_id`

## Instalasi setelah clone

```bash
composer install
```

Pada PowerShell Windows:

```powershell
Copy-Item .env.example .env
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
```

Pastikan `.env` menggunakan `DB_CONNECTION=sqlite` dan tidak memiliki konfigurasi `DB_DATABASE` yang mengarah ke database lain. Kemudian:

```bash
php artisan key:generate
php artisan migrate
php artisan serve
```

Base URL: `http://127.0.0.1:8000/api`. Tidak ada autentikasi pada endpoint tugas lokal ini. Jangan gunakan API terbuka ini langsung untuk produksi.

## Endpoint

| Method | Path | Status sukses |
|---|---|---|
| GET | /categories | 200 |
| POST | /categories | 201 |
| GET | /categories/{id} | 200 |
| PUT/PATCH | /categories/{id} | 200 |
| DELETE | /categories/{id} | 204 |
| GET | /products | 200 |
| POST | /products | 201 |
| GET | /products/{id} | 200 |
| PUT/PATCH | /products/{id} | 200 |
| DELETE | /products/{id} | 204 |

Header: `Accept: application/json`. Untuk request JSON: `Content-Type: application/json`.

### Contoh POST /categories

```json
{"name":"Laptop","description":"Kategori laptop"}
```

### Contoh POST /products

Gunakan `category_id` yang benar-benar tersedia.

```json
{"category_id":1,"name":"ASUS Vivobook","description":"Laptop kuliah","price":8500000,"stock":10}
```

Harga merupakan bilangan bulat rupiah; stok adalah bilangan bulat nonnegatif. Nama kategori unik. PUT membutuhkan field wajib; PATCH hanya memerlukan field yang ingin diubah. Description opsional dan boleh null.

### Pagination dan relasi

`GET /products?per_page=1&page=2` dan `GET /categories?per_page=10&page=1`.

`per_page` default 10, rentang 1–100. Response daftar berisi `data`, `links`, dan `meta`. `ProductResource` menampilkan `category` saat dimuat, `CategoryResource` menampilkan `products` saat dimuat, menggunakan `whenLoaded()`.

## Status code

- 200: pembacaan atau perubahan berhasil
- 201: data dibuat
- 204: data dihapus, tanpa body
- 404: ID tidak ditemukan
- 409: kategori masih memiliki produk
- 422: input atau pagination tidak valid

## Pengujian Postman

1. Jalankan `php artisan serve`.
2. Import `docs/Inventaris-API.postman_collection.json` ke Postman.
3. Periksa variabel koleksi `base_url`.
4. Jalankan seluruh 20 request secara berurutan melalui Collection Runner. ID hasil pembuatan data tersimpan otomatis dan digunakan request berikutnya.
5. Periksa hasil assertions untuk CRUD, relasi, pagination, dan kegagalan validasi. Koleksi menghapus data uji pada bagian akhir.
6. Simpan screenshot hasil run aktual apabila diperlukan untuk bukti pengujian.

Status di atas adalah hasil yang diharapkan. Isi bukti pengujian aktual setelah menjalankan project lokal.

## Referensi

- https://laravel.com/docs/13.x/eloquent-resources
- https://laravel.com/docs/13.x/controllers
- https://laravel.com/docs/13.x/validation
