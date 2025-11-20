# Library Management System Backend

Backend aplikasi perpustakaan berbasis Laravel yang menyediakan layanan REST API untuk mengelola data buku, peminjaman, pengembalian, dan pencarian dengan berbagai filter. Proyek ini dikembangkan sebagai backend dari aplikasi frontend CodeIgniter 4 pada tugas UTS Integrasi Aplikasi Enterprise.

## Fitur Utama

- **Manajemen Buku**: Operasi CRUD lengkap untuk data buku
- **Peminjaman & Pengembalian**: Sistem pencatatan peminjaman dan pengembalian buku
- **Pencarian Lanjutan**: Pencarian buku menggunakan kata kunci dengan dukungan multiple field
- **Filter & Sorting**: Filter berdasarkan kategori dan status dengan sorting dinamis
- **Pagination**: Pagination otomatis menggunakan Laravel Eloquent
- **Validasi Otomatis**: Validasi input menggunakan Form Request
- **Respons Terstruktur**: Format respons JSON yang konsisten menggunakan API Resources

## Teknologi

Proyek ini dibangun menggunakan teknologi berikut:

- **Laravel 10** - PHP Framework
- **Eloquent ORM** - Database abstraction layer
- **Laravel API Resources** - Response transformation
- **Carbon** - Date and time manipulation
- **MySQL** - Relational database management system

## Prasyarat

Sebelum memulai instalasi, pastikan sistem Anda memiliki:

- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Git

## Instalasi

Ikuti langkah-langkah berikut untuk menginstal dan menjalankan proyek:

### 1. Clone Repository

```bash
git clone https://github.com/user/project-backend.git
cd project-backend
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file konfigurasi environment:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Migrasi dan Seeder

Jalankan migrasi database dan seeder untuk data awal:

```bash
php artisan migrate
php artisan db:seed
```

### 6. Jalankan Development Server

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://127.0.0.1:8000`

## Struktur Endpoint

Semua endpoint API berada di bawah prefix `/api`.

### Daftar Endpoint

| Metode | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/books` | Menampilkan daftar buku dengan pagination |
| GET | `/books/{id}` | Menampilkan detail buku tertentu |
| POST | `/books` | Menambahkan buku baru |
| PUT | `/books/{id}` | Mengubah data buku |
| DELETE | `/books/{id}` | Menghapus buku |
| POST | `/books/{id}/borrow` | Meminjam buku |
| POST | `/books/{id}/return` | Mengembalikan buku |

### Query Parameters

API mendukung berbagai query parameter untuk filtering, sorting, dan pagination:

| Parameter | Tipe | Deskripsi |
|-----------|------|-----------|
| `q` | string | Pencarian berdasarkan judul, pengarang, kategori, atau ISBN |
| `kategori` | string | Filter berdasarkan kategori buku |
| `status` | string | Filter berdasarkan status (Tersedia/Dipinjam) |
| `sort_by` | string | Kolom untuk sorting (judul, pengarang, tahun_terbit, dll) |
| `sort_order` | string | Urutan sorting (`asc` atau `desc`) |
| `per_page` | integer | Jumlah data per halaman |
| `page` | integer | Nomor halaman aktif |

### Contoh Penggunaan

**Mencari buku dengan kata kunci:**
```
GET /api/books?q=pemrograman
```

**Filter buku tersedia dengan sorting:**
```
GET /api/books?status=Tersedia&sort_by=judul&sort_order=asc
```

**Filter berdasarkan kategori dengan pagination:**
```
GET /api/books?kategori=Teknologi&per_page=10&page=1
```

## Struktur Direktori

Berikut adalah struktur direktori penting dalam proyek:

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       └── BookController.php    # Controller utama untuk API buku
│   ├── Requests/
│   │   ├── StoreBookRequest.php      # Validasi untuk create
│   │   └── UpdateBookRequest.php     # Validasi untuk update
│   └── Resources/
│       └── BookResource.php          # Response transformer
├── Models/
│   └── Book.php                      # Model Eloquent untuk tabel books
database/
├── migrations/                       # File migrasi database
└── seeders/                          # File seeder untuk data awal
routes/
└── api.php                           # Definisi routing API
```

## Arsitektur API

Proyek ini mengimplementasikan arsitektur REST API dengan pola sebagai berikut:

### Controller Layer
**BookController** menangani logika bisnis termasuk:
- Filtering berdasarkan query parameters
- Sorting dinamis
- Proses peminjaman dan pengembalian buku
- Validasi status buku

### Model Layer
**Book Model** mengatur:
- Interaksi dengan database menggunakan Eloquent ORM
- Relationship dengan tabel lain (jika ada)
- Accessor dan mutator untuk manipulasi data

### Resource Layer
**BookResource** memastikan:
- Format respons JSON yang konsisten
- Transformasi data sebelum dikirim ke client
- Standarisasi struktur response

### Request Validation
**Form Request** menyediakan:
- Validasi otomatis sebelum query dijalankan
- Centralized validation rules
- Custom error messages

**Penting:** Nonaktifkan debug mode di production environment.

## Kontributor

Proyek ini dikembangkan untuk keperluan akademik UTS Integrasi Aplikasi Enterprise.

**Developer:**
- Mohamad Fikri Isfahani (1204230031)

