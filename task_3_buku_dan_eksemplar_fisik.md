# Task 3: Master Judul Buku & Inventaris Eksemplar Fisik

## 1. Instruksi Kepatuhan Wajib
Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.md` (`rule.MD`)** serta **konsisten dengan pola dan konvensi kode existing** tanpa membuat pola baru.

Referensi pola existing yang wajib diikuti:
- **Model**: Attribute Laravel 13 `#[Fillable([...])]` dan `casts()`.
- **Controller & Upload File**: Pola upload file `UserController` (validasi `mimes:jpg,jpeg,png,webp|max:1024`, simpan ke `Storage::disk('public')`, hapus `$oldFile` setelah update sukses, hapus file baru di blok `catch` untuk mencegah *orphan file*, dan `report($e)`).
- **Views**: `<x-app>`, `.dash-card`, `.dash-table.datatable`, `.form.dash-form`, `.select2-default` untuk dropdown relasi, `id="upload"` & `id="preview"` untuk preview sampul buku, `#detailModal` & `#deleteModal`.

---

## 2. Tujuan & Ruang Lingkup
Membangun manajemen **Master Judul Buku (`books`)** dan **Inventaris Eksemplar Fisik (`book_copies`)** sesuai `PRD.md`, sehingga setiap judul buku dapat memiliki banyak unit eksemplar fisik dengan kode inventaris unik, kondisi, dan status ketersediaan yang terpisah.

---

## 3. Rincian Pekerjaan Terukur

### 3.1 Migrations & Models
1. **`books`**:
   - Migration `create_books_table`: `id`, `category_id` (FK `restrict`), `author_id` (FK `restrict`), `publisher_id` (FK `restrict`), `title` (string 255, index), `slug` (string 255, unique), `isbn` (string 20, unique, nullable, index), `publication_year` (smallInteger, nullable), `pages` (integer, nullable), `language` (string 50, default `'Indonesia'`), `shelf_location` (string 50, nullable), `synopsis` (text, nullable), `cover_image` (string 255, nullable), `timestamps`.
   - Model `app/Models/Book.php`: `#[Fillable([...])]`, `casts()` (`publication_year`, `pages`), relasi `belongsTo` ke `Category`, `Author`, `Publisher`, serta `hasMany` ke `BookCopy` (plus helper scope/accessor stok tersedia dari `book_copies` tanpa menyimpan kolom stok manual).
   - Tambahkan relasi `hasMany(Book::class)` pada `Category`, `Author`, `Publisher`.
2. **`book_copies`**:
   - Migration `create_book_copies_table`: `id`, `book_id` (FK `cascade`), `inventory_code` (string 50, unique, index), `condition` (enum: `good`, `fair`, `damaged`, default `'good'`), `status` (enum: `available`, `borrowed`, `reserved`, `maintenance`, `lost`, default `'available'`), `acquired_date` (date, nullable), `notes` (text, nullable), `timestamps`, index `(book_id, status)`.
   - Model `app/Models/BookCopy.php`: `#[Fillable([...])]`, `casts()` (`acquired_date => 'date'`), relasi `belongsTo(Book::class)`.

### 3.2 Routing & Hak Akses (`routes/web.php`)
- Daftarkan di dalam grup `Route::middleware(['auth', 'role:Admin'])`:
  - `Route::resource('/books', BookController::class);`
  - `Route::resource('/book-copies', BookCopyController::class);`

### 3.3 Controllers
- **`BookController`**:
  - `index()`: eager load `category`, `author`, `publisher`, dan `withCount` eksemplar total vs `available`.
  - `create()` & `edit()`: kirim daftar `categories`, `authors`, `publishers`.
  - `store()` & `update()`: generate `slug` unik dari `title`, validasi `isbn` unik dengan `Rule::unique('books', 'isbn')->ignore($book->id)`, upload `cover_image` ke folder `books` pada disk `public`.
  - `destroy()`: cegah penghapusan jika masih memiliki eksemplar yang sedang dipinjam/direservasi atau riwayat transaksi; hapus `cover_image` dari `Storage::disk('public')` saat berhasil dihapus.
- **`BookCopyController`**:
  - `index()`: eager load `book`, tampilkan kode inventaris, kondisi, dan status dengan badge warna konsisten.
  - `store()`: dukung penambahan 1 unit maupun batch (misal input `quantity` opsional untuk generate beberapa `inventory_code` berurutan format `INV-YYYY-XXXX` dalam `DB::transaction()`).
  - `update()` & `destroy()`: validasi `inventory_code` unik (`Rule::unique`), cegah hapus atau ubah status sembarangan jika unit sedang berstatus `borrowed`.

### 3.4 Views & Sidebar (`resources/views/`)
- Buat view lengkap (`index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`) untuk:
  - `resources/views/books/` (gunakan `select2-default` untuk Kategori/Penulis/Penerbit, `id="upload"` & `id="preview"` untuk `cover_image`, fallback `img/noprofil.png` atau placeholder buku jika `cover_image` kosong).
  - `resources/views/book_copies/` (tampilkan kode inventaris, judul buku, kondisi, status, tanggal perolehan).
- Tambahkan menu **Data Buku** dan **Eksemplar Buku** di sidebar `resources/views/layouts/app.blade.php` khusus `Admin`.

### 3.5 Seeder Data Dummy (`id_ID`)
- Buat `BookSeeder` (minimal 10–15 judul buku beragam kategori/penulis/penerbit) dan `BookCopySeeder` (masing-masing judul memiliki 2–5 eksemplar fisik dengan variasi `condition` dan `status`, mayoritas `available` dan sebagian `borrowed`/`maintenance` untuk keperluan visualisasi stok dan transaksi). Daftarkan di `DatabaseSeeder.php`.

---

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Relasi `categories`/`authors`/`publishers` → `books` → `book_copies` berjalan sesuai aturan `restrict`/`cascade` di SQLite.
2. Upload, preview, update, dan hapus `cover_image` buku berjalan tanpa meninggalkan *orphan file*.
3. Penambahan eksemplar fisik mendukung kode inventaris unik (`INV-YYYY-XXXX`), baik satuan maupun batch.
4. Seeder menghasilkan data dummy buku dan eksemplar fisik yang siap digunakan untuk sirkulasi dan visualisasi stok.
5. Feature Test Pest untuk RBAC dan CRUD `books` & `book_copies` lulus 100%, serta `php artisan view:cache` dan Laravel Pint bersih.
