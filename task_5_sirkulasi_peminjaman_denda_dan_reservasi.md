# Task 5: Sirkulasi Peminjaman, Pengembalian, Denda Otomatis & Reservasi

## 1. Instruksi Kepatuhan Wajib
Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.md` (`rule.MD`)** serta **konsisten dengan pola dan konvensi kode existing** tanpa membuat pola baru.

Referensi pola existing yang wajib diikuti:
- **Model**: Attribute Laravel 13 `#[Fillable([...])]` dan `casts()`.
- **Controller & Service**: Resource Controller standar (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) ditambah method aksi terarah (`returnBook`, `extend`, `pay`, `waive`, `ready`, `fulfill`, `cancel`), validasi Bahasa Indonesia, `DB::transaction()`, `try-catch` + `report($e)`, flash message `success`/`error`.
- **Views**: `<x-app>`, `.dash-card`, `.dash-table.datatable`, `.form.dash-form`, `.select2-default`, `#detailModal` & `#deleteModal`.

---

## 2. Tujuan & Ruang Lingkup
Membangun inti operasional perpustakaan sesuai `PRD.md`: transaksi **Peminjaman & Pengembalian (`borrowings`)**, kalkulasi **Denda Keterlambatan Otomatis (`fines`)** berbasis zona waktu `Asia/Makassar` (WITA), **Reservasi Buku Online (`book_reservations`)**, serta **Artisan Command** sinkronisasi keterlambatan & kedaluwarsa reservasi harian.

---

## 3. Rincian Pekerjaan Terukur

### 3.1 Migrations & Models
1. **`book_reservations`** (dibuat sebelum `borrowings` karena `borrowings.reservation_id` merujuk ke tabel ini):
   - Columns: `id`, `reservation_code` (string 40, unique), `member_id` (FK `cascade`), `book_id` (FK `cascade`), `book_copy_id` (FK `nullOnDelete`, nullable), `reserved_at` (datetime), `expires_at` (datetime, nullable), `status` (enum: `pending`, `ready`, `fulfilled`, `cancelled`, `expired`, default `'pending'`), `notes` (text, nullable), `timestamps`. Index: `(book_id, status)`, `(member_id, status)`.
   - Model `app/Models/BookReservation.php`.
2. **`borrowings`**:
   - Columns: `id`, `borrowing_code` (string 40, unique), `member_id` (FK `restrict`), `book_copy_id` (FK `restrict`), `processed_by` (FK ke `users.id` `restrict`), `reservation_id` (FK `nullOnDelete`, nullable), `borrowed_at` (datetime), `due_date` (date, index), `returned_at` (datetime, nullable), `extended_count` (unsignedTinyInteger, default `0`), `return_condition` (enum: `good`, `fair`, `damaged`, `lost`, nullable), `status` (enum: `borrowed`, `returned`, `overdue`, `lost`, default `'borrowed'`), `notes` (text, nullable), `timestamps`. Index: `(member_id, status)`.
   - Model `app/Models/Borrowing.php`.
3. **`fines`**:
   - Columns: `id`, `borrowing_id` (FK `cascade`), `member_id` (FK `restrict`), `paid_by` (FK ke `users.id` `nullOnDelete`, nullable), `fine_type` (enum: `late`, `damaged`, `lost`, default `'late'`), `late_days` (unsignedInteger, default `0`), `daily_rate` (unsignedInteger, default `1000`), `amount` (unsignedInteger), `status` (enum: `unpaid`, `paid`, `waived`, default `'unpaid'`), `paid_at` (datetime, nullable), `notes` (text, nullable), `timestamps`. Index: `(member_id, status)`.
   - Model `app/Models/Fine.php`.
- Lengkapi relasi pada `Member`, `Book`, `BookCopy`, dan `User`.

### 3.2 Service Classes (`app/Services/`) & Business Rules (`Asia/Makassar`)
1. **`BorrowingService`**:
   - `borrow()`: validasi di dalam `DB::transaction()`:
     1. Anggota berstatus `active` dan belum melewati `expired_date`.
     2. Anggota tidak memiliki denda `unpaid`.
     3. Jumlah pinjaman aktif (`borrowed` / `overdue`) < `max_borrow_quota`.
     4. Eksemplar berstatus `available` (atau `reserved` milik reservasi anggota tersebut).
     5. Generate `borrowing_code` (`BRW-YYYYMMDD-XXXX`), set `borrowed_at = now('Asia/Makassar')`, `due_date = today('Asia/Makassar')->addDays(7)`, ubah `book_copies.status = 'borrowed'`.
   - `returnBook()`: isi `returned_at`, `return_condition`, ubah status `borrowings` (`returned` atau `lost`), perbarui kondisi & status `book_copies` (`available` / `maintenance` / `lost`), dan panggil `FineService` jika `returned_at > due_date` atau kondisi `damaged`/`lost`.
   - `extend()`: validasi `extended_count < 1`, belum melewati `due_date`, dan tidak ada reservasi `pending` untuk buku tersebut; tambah `due_date` +7 hari dan `extended_count++`.
2. **`FineService`**:
   - Hitung `late_days = max(0, due_date->diffInDays(returned_at_date, false))` pada zona waktu `Asia/Makassar`.
   - Tarif standar `daily_rate = 1000` (Rp 1.000/hari), buat record `fines` (`status = 'unpaid'`) otomatis.
   - Method `markAsPaid()` (`paid_at`, `paid_by`) dan `waive()` (`waived`, catatan alasan).
3. **`ReservationService`**:
   - `createReservation()`: cegah jika anggota `suspended`/`inactive`, punya denda `unpaid`, atau sudah punya reservasi aktif (`pending`/`ready`) untuk `book_id` yang sama.
   - `markReady()`: kaitkan `book_copy_id` (`available` → `reserved`), set `expires_at` (+48 jam WITA).
   - `fulfillToBorrowing()`: konversi reservasi `ready` menjadi transaksi `borrowings` dan ubah status menjadi `fulfilled`.
   - `cancel()` & `expireOverdueReservations()`: lepaskan `book_copy_id` kembali ke `available`.

### 3.3 Artisan Command & Schedule (`routes/console.php`)
- Buat command `library:sync-overdue` (`app/Console/Commands/SyncOverdueLibraryCommand.php`) untuk menandai `borrowings` yang melewati `due_date` menjadi `overdue` dan `book_reservations` yang melewati `expires_at` menjadi `expired` (melepas `book_copy`).
- Daftarkan jadwal harian pukul `00:05` timezone `Asia/Makassar` di `routes/console.php`.

### 3.4 Routing, Controllers & Views (`Admin`)
- Daftarkan di `routes/web.php` (grup `auth` + `role:Admin`):
  - `Route::resource('/borrowings', BorrowingController::class)` + `POST /borrowings/{borrowing}/return` & `POST /borrowings/{borrowing}/extend`.
  - `Route::resource('/fines', FineController::class)` + `POST /fines/{fine}/pay` & `POST /fines/{fine}/waive`.
  - `Route::resource('/reservations', BookReservationController::class)` + `POST /reservations/{reservation}/ready`, `POST /reservations/{reservation}/fulfill`, `POST /reservations/{reservation}/cancel`.
- Buat views NiceAdmin untuk `borrowings/`, `fines/`, dan `reservations/`, serta tambahkan menu **Peminjaman**, **Denda**, dan **Reservasi** di sidebar `resources/views/layouts/app.blade.php` khusus `Admin`.

### 3.5 Seeder Data Dummy (`id_ID`)
- Buat `BorrowingSeeder`, `FineSeeder`, dan `BookReservationSeeder` dengan skenario lengkap: pinjaman aktif, pinjaman terlambat (`overdue`), pinjaman selesai (`returned`), denda `unpaid`/`paid`/`waived`, dan reservasi `pending`/`ready`/`fulfilled` (dengan rentang tanggal beberapa bulan terakhir agar grafik tren peminjaman bulanan di dashboard tampil informatif). Daftarkan di `DatabaseSeeder.php`.

---

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Validasi kuota pinjam, status anggota, denda `unpaid`, dan status eksemplar berjalan ketat di dalam `DB::transaction()`.
2. Pengembalian terlambat otomatis menghitung `late_days` berdasarkan zona waktu `Asia/Makassar` dan membuat record `fines` (`unpaid`).
3. Perpanjangan hanya diizinkan maksimal 1 kali dan ditolak jika sudah terlambat atau ada reservasi aktif.
4. Alur reservasi (`pending` → `ready` → `fulfilled`/`expired`/`cancelled`) menyinkronkan status `book_copies` dengan benar.
5. Command `php artisan library:sync-overdue` berjalan sukses, dan Feature Test Pest untuk seluruh skenario sirkulasi, denda, serta reservasi lulus 100%.
