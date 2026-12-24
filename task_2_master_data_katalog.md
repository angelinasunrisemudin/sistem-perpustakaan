# Task 2: Master Data Katalog (Kategori, Penulis, dan Penerbit)

## 1. Instruksi Kepatuhan Wajib
Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.md` (`rule.MD`)** serta **konsisten dengan pola dan konvensi kode existing** tanpa membuat pola baru.

Referensi pola existing yang wajib diikuti:
- **Model**: Attribute Laravel 13 `#[Fillable([...])]` dan `casts()`.
- **Controller**: Resource Controller 7 method (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan Route Model Binding, validasi Bahasa Indonesia, `Rule::unique(...)->ignore($model->id)`, `try-catch` + `report($e)`, dan flash message `success`/`error`.
- **Views**: `<x-app>`, 2 blok `.dash-card`, tabel `.dash-table.datatable`, form `.form.dash-form` (Parsley.js), tombol aksi `.action-group`, modal global `#detailModal` & `#deleteModal`, dan `show.blade.php` sebagai partial HTML.

---

## 2. Tujuan & Ruang Lingkup
Membangun 3 modul master data katalog buku sesuai `PRD.md` (`categories`, `authors`, `publishers`) beserta CRUD NiceAdmin, proteksi relasi, menu sidebar khusus `Admin`, dan data dummy Seeder.

---

## 3. Rincian Pekerjaan Terukur

### 3.1 Migrations & Models
1. **`categories`**:
   - Migration `create_categories_table`: `id`, `name` (string 100, unique), `slug` (string 120, unique, index), `description` (text, nullable), `timestamps`.
   - Model `app/Models/Category.php`: `#[Fillable(['name', 'slug', 'description'])]`.
2. **`authors`**:
   - Migration `create_authors_table`: `id`, `name` (string 150, index), `nationality` (string 80, nullable), `birth_year` (smallInteger, nullable), `bio` (text, nullable), `timestamps`.
   - Model `app/Models/Author.php`: `#[Fillable(['name', 'nationality', 'birth_year', 'bio'])]`, `casts()` untuk `birth_year => 'integer'`.
3. **`publishers`**:
   - Migration `create_publishers_table`: `id`, `name` (string 150, unique, index), `address` (text, nullable), `phone` (string 30, nullable), `email` (string 120, nullable), `website` (string 255, nullable), `timestamps`.
   - Model `app/Models/Publisher.php`: `#[Fillable(['name', 'address', 'phone', 'email', 'website'])]`.

### 3.2 Routing & Hak Akses (`routes/web.php`)
- Daftarkan di dalam grup `Route::middleware(['auth', 'role:Admin'])`:
  - `Route::resource('/categories', CategoryController::class);`
  - `Route::resource('/authors', AuthorController::class);`
  - `Route::resource('/publishers', PublisherController::class);`

### 3.3 Controllers
- **`CategoryController`**:
  - Generate `slug` otomatis dari `name` (`Str::slug(...)`) dengan validasi unik pada `name` dan `slug`.
  - Pada `destroy()`: tangani `QueryException` / cek relasi ke `books` (jika sudah ada di Task 3) agar menampilkan pesan error ramah Bahasa Indonesia jika masih digunakan oleh data buku.
- **`AuthorController`**:
  - Validasi `name` wajib, `birth_year` opsional (integer 4 digit/rentang wajar), `nationality` dan `bio` opsional.
- **`PublisherController`**:
  - Validasi `name` wajib & unik, `email` format email opsional, `website` format URL opsional, `phone` dan `address` opsional.

### 3.4 Views & Sidebar (`resources/views/`)
- Buat view lengkap (`index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`) untuk:
  - `resources/views/categories/`
  - `resources/views/authors/`
  - `resources/views/publishers/`
- Tambahkan menu navigasi pada `resources/views/layouts/app.blade.php` di dalam blok `@if (auth()->user()?->role === 'Admin')` untuk **Kategori**, **Penulis**, dan **Penerbit** dengan class `nav-link-item` dan ikon Font Awesome yang sesuai.

### 3.5 Seeder Data Dummy (`id_ID`)
- Buat `CategorySeeder`, `AuthorSeeder`, dan `PublisherSeeder` dengan data realistis perpustakaan Indonesia (contoh kategori: *Teknologi Informasi*, *Sastra Indonesia*, *Sains & Matematika*, *Sejarah*, *Ekonomi & Bisnis*; penulis dan penerbit terkenal Indonesia/global) dan daftarkan di `DatabaseSeeder.php`.

---

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Migrasi `categories`, `authors`, dan `publishers` berjalan bersih di SQLite dengan `PRAGMA foreign_keys = ON`.
2. Seluruh operasi CRUD untuk ketiga modul hanya dapat diakses oleh `Admin` (`Anggota` mendapat `403`).
3. Validasi form berjalan di sisi client (Parsley.js) dan server (Laravel Bahasa Indonesia), serta modal Detail & Hapus berfungsi tanpa duplikasi modal.
4. Seeder mengisi data dummy kategori, penulis, dan penerbit secara konsisten.
5. Feature Test Pest untuk RBAC dan CRUD ketiga master data lulus 100%, serta `php artisan view:cache` dan Laravel Pint bersih.
