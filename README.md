# NiceDash — Laravel Admin Dashboard

**NiceDash** adalah aplikasi *starter kit* admin dashboard berbasis **Laravel 13** dan **Bootstrap 5.3** dengan antarmuka responsif, manajemen pengguna berbasis role, pengaturan aplikasi dinamis, serta komponen modal global yang siap pakai untuk pengembangan modul CRUD baru.

---

## Fitur Utama

- **Autentikasi & Otorisasi Berbasis Role**
  - Halaman login, logout, dan middleware `role` (`Superadmin`, `Admin`).
  - *Quick Switch User* di topbar untuk mempermudah pengujian antar-role saat pengembangan.
- **Dashboard & Statistik**
  - Kartu ringkasan jumlah pengguna (`Total User`, `Superadmin`, `Admin`).
  - Grafik distribusi pengguna berdasarkan role menggunakan **Chart.js**.
- **Profil Pengguna**
  - Halaman lihat profil (`My Profile`) dan ubah profil (`Change User`) termasuk upload avatar dengan *live preview*.
  - Verifikasi **Kata Sandi Saat Ini** saat mengubah email/kata sandi, aturan kata sandi minimal 8 karakter (huruf & angka), serta invalidasi sesi perangkat lain.
- **Manajemen User (Khusus `Superadmin`)**
  - CRUD lengkap (Create, Read, Edit, Show, Delete) dengan **DataTables**, validasi client-side **Parsley.js**, dan validasi server-side berbahasa Indonesia.
  - Upload avatar ke `storage/app/public/avatars` dengan pembersihan file lama otomatis.
- **Pengaturan Aplikasi (`Setting`)**
  - Pengelolaan nama aplikasi, copyright, keywords, deskripsi, dan logo secara dinamis untuk seluruh layout (`app` & `guest`).
- **Komponen UI & Aset Lokal**
  - Modal global `#detailModal` (ukuran dinamis: `sm`, `md`, `lg`, `xl`, `fullscreen`) dan `#deleteModal` di `resources/views/layouts/app.blade.php`.
  - Notifikasi flash message otomatis menggunakan **SweetAlert2**.
  - Seluruh library frontend tersimpan lokal di `public/vendor/` (hybrid dengan Google Fonts `Plus Jakarta Sans`).
- **Keamanan Dasar**
  - HTTP Security Headers melalui `SecurityHeadersMiddleware` (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, dan `HSTS` pada HTTPS).
  - Penanganan error aman menggunakan `report($e)` tanpa mengekspos detail exception internal ke pengguna.

---

## Teknologi & Library

| Kategori | Paket / Versi |
| :--- | :--- |
| **Backend** | PHP `^8.3`, Laravel `^13.17` |
| **Frontend UI** | Bootstrap `5.3.3`, Font Awesome `6.7.2`, Google Fonts (`Plus Jakarta Sans`) |
| **Interaksi & Tabel** | jQuery `3.7.1`, DataTables `2.2.1` (Bootstrap 5), Select2 `4.1.0-rc.0` |
| **Visualisasi & UX** | Chart.js `4.4.4`, SweetAlert2 `11.26.26`, Parsley.js `2.9.2` |
| **Testing & Tooling** | Pest `^5.3`, Laravel Pint `^1.27` |

---

## Persyaratan Sistem

- PHP >= 8.3 (dengan ekstensi standar Laravel: `mbstring`, `openssl`, `pdo`, `fileinfo`, dll.)
- Composer >= 2.x
- Database: SQLite (default), MySQL/MariaDB, atau PostgreSQL
- Node.js & NPM (opsional, hanya diperlukan jika ingin menggunakan Vite)

---

## Instalasi & Menjalankan Aplikasi

1. **Clone repository & masuk ke direktori proyek**
   ```bash
   git clone <url-repository>
   cd laravel-nicedash
   ```

2. **Install dependensi Composer**
   ```bash
   composer install
   ```

3. **Salin file environment dan generate application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di `.env`**  
   Secara default aplikasi menggunakan SQLite. Jika memakai SQLite, pastikan file database tersedia:
   ```bash
   touch database/database.sqlite
   ```
   *(Atau ubah `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sesuai database Anda.)*

5. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage (untuk avatar & logo)**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://localhost:8000`.

---

## Akun Bawaan (Seeder)

Setelah menjalankan `php artisan migrate --seed`, akun berikut tersedia untuk login:

| Role | Email | Kata Sandi |
| :--- | :--- | :--- |
| **Superadmin** | `superadmin@gmail.com` | `123` |
| **Admin** | `admin@gmail.com` | `123` |

> **Catatan:** Segera ganti kata sandi bawaan sebelum aplikasi digunakan di lingkungan produksi.

---

## Struktur Direktori Utama

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php        # Login, logout, switch user
│   │   ├── DashboardController.php   # Dashboard, profil & ubah profil
│   │   ├── SettingController.php     # Pengaturan aplikasi & logo
│   │   └── UserController.php        # CRUD User (khusus Superadmin)
│   └── Middleware/
│       ├── RoleMiddleware.php        # Pembatasan akses berdasarkan role
│       └── SecurityHeadersMiddleware.php # HTTP security headers global
├── Models/
│   ├── Setting.php
│   └── User.php
public/
├── css/style.css                     # Stylesheet utama NiceDash
├── js/app.js                         # Sidebar, DataTables auto-init, dll.
└── vendor/                           # Library CSS/JS & webfonts lokal
resources/views/
├── auth/login.blade.php
├── dashboard/                        # index, show, edit
├── layouts/                          # app.blade.php, guest.blade.php
├── setting/index.blade.php
└── user/                             # index, create, edit, show
```

---

## Panduan Membuat Modul CRUD Baru

Standar penulisan modul CRUD (Controller, validasi, upload file, DataTables, Parsley.js, serta penggunaan `#detailModal` dan `#deleteModal` global) terdokumentasi di [rule.MD](rule.MD).

---

## Pengujian

```bash
php artisan test
```

---

## Lisensi

Aplikasi ini dirilis di bawah lisensi [MIT](https://opensource.org/licenses/MIT).
