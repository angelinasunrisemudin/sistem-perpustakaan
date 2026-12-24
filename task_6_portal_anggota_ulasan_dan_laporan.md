# Task 6: Portal Anggota, Ulasan Buku, Laporan & Penyempurnaan Dashboard

## 1. Instruksi Kepatuhan Wajib
Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.md` (`rule.MD`)** serta **konsisten dengan pola dan konvensi kode existing** tanpa membuat pola baru.

Referensi pola existing yang wajib diikuti:
- **Model**: Attribute Laravel 13 `#[Fillable([...])]` dan `casts()`.
- **Controller**: Validasi Bahasa Indonesia, Route Model Binding, pengecekan kepemilikan data (otorisasi agar `Anggota` tidak bisa mengakses data milik anggota lain), `try-catch` + `report($e)`, dan flash message `success`/`error`.
- **Views**: `<x-app>`, `.dash-card`, `.dash-table.datatable`, `.form.dash-form`, Chart.js untuk grafik dashboard, `#detailModal` & `#deleteModal`.

---

## 2. Tujuan & Ruang Lingkup
Melengkapi fitur **Layanan Mandiri Anggota (Self-Service)**, **Ulasan & Rating Buku (`book_reviews`)**, **Laporan Perpustakaan (`Admin`)**, serta **Penyempurnaan Dashboard** sesuai `PRD.md` agar aplikasi siap produksi untuk kedua role (`Admin` dan `Anggota`).

---

## 3. Rincian Pekerjaan Terukur

### 3.1 Ulasan & Rating Buku (`book_reviews`)
- **Migration `create_book_reviews_table`**:
  - Columns: `id`, `book_id` (FK `cascade`), `member_id` (FK `cascade`), `rating` (unsignedTinyInteger, 1–5), `review` (text, nullable), `is_visible` (boolean, default `true`), `timestamps`. Unique composite: `(book_id, member_id)`.
- **Model `app/Models/BookReview.php`**:
  - `#[Fillable(['book_id', 'member_id', 'rating', 'review', 'is_visible'])]`, `casts()` (`rating => 'integer'`, `is_visible => 'boolean'`), relasi `belongsTo` ke `Book` & `Member`.
- **Moderasi Admin (`BookReviewController`)**:
  - Route di grup `role:Admin`: `Route::resource('/reviews', BookReviewController::class)->only(['index', 'update', 'destroy'])`.
  - Admin dapat melihat seluruh ulasan, menyembunyikan/menampilkan (`is_visible`), atau menghapus ulasan spam.

### 3.2 Portal Mandiri Anggota (`auth` / `role:Anggota`)
- **Katalog Buku (`CatalogController`)**:
  - `GET /katalog` — Pencarian & filter buku berdasarkan judul, ISBN, kategori, penulis, atau penerbit; tampilkan ketersediaan eksemplar (`available`) dan rata-rata rating.
  - `GET /katalog/{book:slug}` — Detail bibliografi lengkap, lokasi rak (`shelf_location`), daftar status unit eksemplar, ulasan anggota (`is_visible = true`), tombol ajukan reservasi, serta form tambah/ubah ulasan (`POST /katalog/{book}/review`) khusus anggota yang pernah meminjam buku tersebut.
- **Layanan Pribadi Anggota (`MemberPortalController`)**:
  - `GET /peminjaman-saya` — Daftar buku sedang dipinjam (dengan hitung mundur jatuh tempo WITA) dan riwayat peminjaman pribadi.
  - `GET /denda-saya` — Rincian tagihan dan riwayat denda pribadi (`unpaid`, `paid`, `waived`).
  - `GET /reservasi-saya`, `POST /reservasi-saya`, `PATCH /reservasi-saya/{reservation}/cancel` — Ajukan dan batalkan reservasi pribadi (dengan validasi kepemilikan `reservation->member_id === auth()->user()->member?->id`, `abort(403)` jika bukan miliknya).

### 3.3 Laporan Perpustakaan (`ReportController`, khusus `Admin`)
- Route di grup `role:Admin`:
  - `GET /reports` / `GET /reports/inventory` — Laporan Inventaris Buku & Kondisi Eksemplar.
  - `GET /reports/circulations` — Laporan Sirkulasi Peminjaman & Pengembalian (filter rentang tanggal).
  - `GET /reports/fines` — Laporan Keterlambatan & Pemasukan Denda.
  - `GET /reports/popular` — Laporan Buku Terpopuler & Anggota Paling Aktif.
- Sediakan tampilan tabel ringkas yang bersih serta tombol cetak (`window.print()` dengan CSS print-friendly) atau ekspor CSV sederhana tanpa library tambahan yang melanggar pola existing.

### 3.4 Penyempurnaan Dashboard (`DashboardController` & `dashboard/index.blade.php`)
- **Untuk `Admin`**:
  - KPI Cards: total judul buku, total eksemplar tersedia vs dipinjam, peminjaman aktif, peminjaman jatuh tempo/terlambat hari ini, total denda belum lunas, dan jumlah reservasi `pending`.
  - Grafik Chart.js: grafik tren peminjaman bulanan + distribusi pengguna (`Admin` vs `Anggota`).
- **Untuk `Anggota`**:
  - KPI Cards: jumlah buku sedang dipinjam, tanggal jatuh tempo terdekat, total denda belum dibayar, dan status reservasi aktif.
  - Daftar/kartu rekomendasi buku populer berdasarkan rating & jumlah peminjaman, dengan tautan cepat ke `/katalog`.

### 3.5 Sidebar Terkelompok & Seeder Ulasan
- Perbarui `resources/views/layouts/app.blade.php` agar menu sidebar terkelompok rapi berdasarkan role:
  - **Menu Umum**: `Dashboard`, `Katalog Buku`.
  - **Menu `Anggota`**: `Peminjaman Saya`, `Reservasi Saya`, `Denda Saya`.
  - **Menu `Admin`**: `Kategori`, `Penulis`, `Penerbit`, `Data Buku`, `Eksemplar Buku`, `Anggota`, `Peminjaman`, `Reservasi`, `Denda`, `Moderasi Ulasan`, `Laporan`, `User`, `Setting`.
- Buat `BookReviewSeeder` dengan data dummy ulasan & rating realistis (`id_ID`) untuk buku-buku yang pernah dipinjam, dan daftarkan di `DatabaseSeeder.php`.

---

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Anggota dapat menelusuri katalog, mengajukan/membatalkan reservasi miliknya, melihat peminjaman & denda pribadinya, serta memberi/mengubah 1 ulasan per judul buku yang pernah dipinjam.
2. Proteksi otorisasi mencegah `Anggota` mengakses data peminjaman/denda/reservasi milik anggota lain (`403`).
3. Admin dapat memoderasi ulasan, melihat 4 jenis laporan perpustakaan, dan memantau dashboard statistik global.
4. Dashboard `Admin` dan `Anggota` menampilkan metrik dan visualisasi yang akurat sesuai role.
5. Seluruh suite Feature Test Pest (termasuk end-to-end RBAC, sirkulasi, portal anggota, ulasan, dan laporan), `php artisan view:cache`, dan Laravel Pint lulus 100%.
