# BTN Technical Test - Full Stack Developer (Backend)

Proyek ini adalah API manajemen produk sederhana yang dibangun menggunakan Node.js, Express, TypeScript, dan PostgreSQL sebagai bagian dari tahap teknikal test di Bank BTN.

## 🚀 Tech Stack

- **Runtime**: Node.js (ES Modules)
- **Language**: TypeScript
- **Framework**: Express.js
- **ORM**: TypeORM
- **Database**: PostgreSQL
- **Validation**: Zod
- **Logging**: Winston/Winston-based logger

## 📂 Struktur Proyek

Menggunakan arsitektur **Controller-Service** untuk pemisahan logika yang bersih:
- `src/controllers`: Menangani request/response HTTP.
- `src/entities`: Definisi skema database.
- `src/errors`: Penanganan error terpusat.
- `src/request`: Validasi skema input (Zod) dan format output.
- `src/services`: Logika bisnis dan akses database.
- `src/routes`: Definisi jalur API.

## ⚙️ Cara Menjalankan

### 1. Prasyarat
- Node.js versi 18+ 
- PostgreSQL berjalan di sistem Anda.

### 2. Setup Database
Buat database baru di PostgreSQL dengan nama `test_btn_backend`:
```sql
CREATE DATABASE test_btn_backend;
```

### 3. Instalasi
```bash
# Clone atau masuk ke folder project
npm install
```

### 4. Konfigurasi
Buka file `src/data-source.ts` dan sesuaikan kredensial PostgreSQL Anda (`username`, `password`, `host`).

### 5. Jalankan Aplikasi
```bash
# Mode Pengembangan (Auto-reload)
npm run dev

# Build ke JavaScript
npm run build

# Jalankan Production
npm run start
```

## 📡 API Endpoints

Semua request dan response menggunakan format JSON.


| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| **GET** | `/api/products` | Mendapatkan semua daftar produk |
| **POST** | `/api/products` | Menambahkan produk baru |
| **PUT** | `/api/products/:id` | Memperbarui produk berdasarkan ID |
| **DELETE** | `/api/products/:id` | Menghapus produk berdasarkan ID |

### Contoh Request POST (Create)
**URL**: `http://localhost:3000/api/products`  
**Body**:
```json
{
  "name": "Laptop Gaming",
  "price": 15000000
}
```

### Struktur Response
Aplikasi ini menggunakan struktur response yang konsisten:
```json
{
  "status": "success",
  "message": "Product created successfully",
  "data": {
    "id": 1,
    "name": "Laptop Gaming",
    "price": 15000000
  }
}
```

## 🛡️ Validasi & Error Handling
- Validasi input menggunakan **Zod** (Nama min. 3 karakter, Harga harus angka positif).
- Jika terjadi kesalahan validasi, API akan mengembalikan status `400` dengan detail field yang salah.
- Error bisnis lainnya ditangani secara terpusat lewat `errorMiddleware`.

---
**Author**: Yusuf Aryadilla
