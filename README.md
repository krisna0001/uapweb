# README.md
# [Nama Proyek] - Web Dashboard Application

## 📋 Daftar Isi
- [Deskripsi Proyek](#deskripsi-proyek)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Fitur Utama](#fitur-utama)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Panduan Penggunaan](#panduan-penggunaan)
- [Struktur Proyek](#struktur-proyek)
- [API Endpoints](#api-endpoints)

---

## 🎯 Deskripsi Proyek

Proyek ini adalah Website Dashboard Application yang dikembangkan sebagai Ujian Akhir Praktik (UAP) mata kuliah Pemrograman Web. Aplikasi ini mengimplementasikan autentikasi berbasis JWT dan memberikan fitur CRUD (Create, Read, Update, Delete) yang terproteksi.

**Tema:** [Sebutkan tema proyek Anda]

---

## 🛠️ Teknologi yang Digunakan

### Backend
- **Laravel 12** - PHP Framework
- **JSON Web Token (JWT)** - Autentikasi & Otorisasi
- **MySQL/PostgreSQL** - Database
- **Composer** - Package Manager PHP

### Frontend
- **Tailwind CSS** - UI Framework
- **[Vue.js/React/Next.js/Laravel Blade]** - Frontend Framework
- **Axios** - HTTP Client
- **Node.js & npm** - JavaScript Runtime & Package Manager

### Tools Tambahan
- **Git** - Version Control
- **Postman** - API Testing (opsional)

---

## ✨ Fitur Utama

### 1. Autentikasi & Otorisasi
- ✅ Register akun pengguna baru
- ✅ Login dengan email & password
- ✅ JWT Token management (Issue, Refresh, Revoke)
- ✅ Proteksi route dengan middleware JWT

### 2. Dashboard
- ✅ Landing page dashboard setelah login
- ✅ Menampilkan data [sesuai tema Anda]
- ✅ Responsive design dengan Tailwind CSS

### 3. Fitur CRUD
- ✅ **Create** - Tambah data baru (hanya untuk user login)
- ✅ **Read** - Tampilkan daftar & detail data
- ✅ **Update** - Edit data yang sudah ada (hanya untuk user login)
- ✅ **Delete** - Hapus data (hanya untuk user login)

### 4. Keamanan
- ✅ Password hashing dengan bcrypt
- ✅ JWT token validation
- ✅ CORS configuration
- ✅ Input validation & sanitization

---

## 🚀 Instalasi

### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js & npm
- MySQL/PostgreSQL
- Git

### Langkah Instalasi

#### 1. Clone Repository
```bash
git clone <repository-url>
cd <project-name>
```

#### 2. Setup Backend (Laravel)
```bash
# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate JWT secret
php artisan jwt:secret
```

#### 3. Setup Database
```bash
# Edit .env file dan sesuaikan database credentials
# Kemudian jalankan migration
php artisan migrate

# Opsional: Seed database
php artisan db:seed
```

#### 4. Setup Frontend
```bash
# Install JavaScript dependencies
npm install

# Build frontend assets
npm run build

# Atau untuk development
npm run dev
```

#### 5. Jalankan Aplikasi
```bash
# Terminal 1: Jalankan Laravel server
php artisan serve

# Terminal 2: Jalankan frontend dev server (jika menggunakan framework terpisah)
npm run dev
```

Aplikasi akan berjalan di: `http://localhost:8000`

---

## ⚙️ Konfigurasi

### .env File
```env
APP_NAME=Dashboard
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uap_web
DB_USERNAME=root
DB_PASSWORD=

JWT_SECRET=your-jwt-secret-key
JWT_ALGORITHM=HS256
JWT_TTL=60
```

### CORS Configuration
File: `config/cors.php`
```php
'allowed_origins' => ['http://localhost:3000', 'http://localhost:8000'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

---

## 📖 Panduan Penggunaan

### 1. Register Akun Baru
- Klik tombol "Register" di halaman login
- Isi form dengan email dan password
- Klik submit untuk membuat akun

### 2. Login
- Masuk ke halaman login
- Masukkan email & password
- Klik "Login"
- JWT token akan disimpan di localStorage

### 3. Akses Dashboard
- Setelah login, user akan diarahkan ke dashboard
- Dashboard menampilkan [sesuai tema Anda]

### 4. CRUD Operations
- **Tambah Data**: Klik tombol "Add New" → Isi form → Submit
- **Lihat Detail**: Klik "View" pada item yang diinginkan
- **Edit Data**: Klik "Edit" → Ubah data → Submit
- **Hapus Data**: Klik "Delete" → Confirm

### 5. Logout
- Klik tombol "Logout" di navbar
- Token akan dihapus dari localStorage

---

## 📁 Struktur Proyek

```
project-root/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   └── [ResourceController].php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   └── [YourModel].php
│   └── ...
├── routes/
│   ├── api.php
│   └── web.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   ├── js/
│   └── css/
├── config/
│   ├── jwt.php
│   └── cors.php
├── .env.example
├── composer.json
├── package.json
└── README.md
```

---

## 🔗 API Endpoints

### Authentication Routes
| Method | Endpoint | Deskripsi | Auth |
|--------|----------|-----------|------|
| POST | `/api/auth/register` | Register user baru | ❌ |
| POST | `/api/auth/login` | Login user | ❌ |
| POST | `/api/auth/logout` | Logout user | ✅ |
| POST | `/api/auth/refresh` | Refresh JWT token | ✅ |
| GET | `/api/auth/me` | Get user profile | ✅ |

### Resource Routes (Contoh: Items)
| Method | Endpoint | Deskripsi | Auth |
|--------|----------|-----------|------|
| GET | `/api/items` | Ambil semua items | ❌ |
| GET | `/api/items/{id}` | Ambil detail item | ❌ |
| POST | `/api/items` | Buat item baru | ✅ |
| PUT | `/api/items/{id}` | Update item | ✅ |
| DELETE | `/api/items/{id}` | Hapus item | ✅ |

---

## 🔐 Contoh Request dengan JWT

### Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password123"}'
```

### Response
```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "Bearer",
  "expires_in": 3600
}
```

### Access Protected Route
```bash
curl -X GET http://localhost:8000/api/items \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc..."
```

---

## 📝 Catatan Penting

1. **JWT Token**: Disimpan di `localStorage` dan dikirim via header `Authorization: Bearer {token}`
2. **Token Expiry**: Default 60 menit, bisa dikonfigurasi di `.env`
3. **CORS**: Pastikan frontend URL sudah di-whitelist di `config/cors.php`
4. **Database**: Jalankan `php artisan migrate` sebelum mengakses aplikasi
5. **Assets**: Jalankan `npm run build` sebelum production

---

## 🐛 Troubleshooting

### Issue: "Unauthenticated" pada protected routes
- Periksa JWT token di localStorage
- Pastikan header `Authorization` dikirim dengan format `Bearer {token}`
- Cek konfigurasi CORS

### Issue: CORS Error
- Pastikan frontend URL ada di `config/cors.php`
- Reload halaman browser

### Issue: Database Connection Error
- Periksa credentials di `.env`
- Pastikan MySQL/PostgreSQL sudah running
- Jalankan `php artisan migrate`

---

## 📚 Referensi

- [Laravel Documentation](https://laravel.com/docs)
- [JWT-Auth Package](https://github.com/tymondesigns/jwt-auth)
- [Tailwind CSS](https://tailwindcss.com)
- [Axios Documentation](https://axios-http.com)

---

## 👤 Informasi Pengembang

**Nama:** [Nama Anda]
**NPM/NIM:** [NPM/NIM Anda]
**Kelas:** [Kelas Anda]
**Mata Kuliah:** Pemrograman Web
**Tahun Akademik:** [Tahun]

---

## 📄 Lisensi

Proyek ini dibuat untuk keperluan akademik.

---

**Last Updated:** [Tanggal]