# Task 4: Manajemen Anggota Perpustakaan (`members` ↔ `users`)

## 1. Instruksi Kepatuhan Wajib
Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.md` (`rule.MD`)** serta **konsisten dengan pola dan konvensi kode existing** tanpa membuat pola baru.

Referensi pola existing yang wajib diikuti:
- **Model**: Attribute Laravel 13 `#[Fillable([...])]` dan `casts()`.
- **Controller**: Resource Controller 7 method dengan Route Model Binding, validasi Bahasa Indonesia, `DB::transaction()` untuk operasi lintas tabel (`users` + `members`), `try-catch` + `report($e)`, dan flash message `success`/`error`.
- **Views**: `<x-app>`, `.dash-card`, `.dash-table.datatable`, `.form.dash-form`, `#detailModal` & `#deleteModal`, dan `show.blade.php` sebagai partial HTML.

---

## 2. Tujuan & Ruang Lingkup
Membangun modul **Manajemen Anggota (`members`)** yang terhubung *One-to-One* dengan tabel `users` (role `Anggota`) sesuai `PRD.md`, mencakup registrasi akun + profil anggota sekaligus, pengelolaan status keanggotaan (`active`, `suspended`, `inactive`), kuota pinjam (`max_borrow_quota`), serta penyesuaian Seeder agar seluruh akun `Anggota` memiliki profil `members`.

---

## 3. Rincian Pekerjaan Terukur

### 3.1 Migration & Model
- **Migration `create_members_table`**:
  - Kolom: `id`, `user_id` (FK ke `users.id`, unique, `onDelete('cascade')`), `member_code` (string 30, unique, index), `identity_number` (string 50, unique, nullable), `phone` (string 20, nullable), `address` (text, nullable), `join_date` (date), `expired_date` (date, nullable), `status` (enum: `active`, `suspended`, `inactive`, default `'active'`, index), `max_borrow_quota` (unsignedTinyInteger, default `3`), `timestamps`.
- **Model `app/Models/Member.php`**:
  - `#[Fillable([...])]` dan `casts()` (`join_date => 'date'`, `expired_date => 'date'`, `max_borrow_quota => 'integer'`).
  - Relasi `belongsTo(User::class)`.
  - Helper method/scope seperti `isActive()` (memeriksa `status === 'active'` dan `expired_date` belum lewat jika terisi).
- **Model `app/Models/User.php`**:
  - Tambahkan relasi `hasOne(Member::class)`.

### 3.2 Routing & Hak Akses (`routes/web.php`)
- Daftarkan di dalam grup `Route::middleware(['auth', 'role:Admin'])`:
  - `Route::resource('/members', MemberController::class);`

### 3.3 Controller (`app/Http/Controllers/MemberController.php`)
- **`index()`**: `Member::with('user')->latest()->get()`, tampilkan kode anggota, nama user, email, nomor identitas (NIS/NIM/NIK), status keanggotaan, dan kuota pinjam.
- **`store()`**:
  - Validasi data akun (`name`, `email`, `password` confirmed, `avatar` opsional) sekaligus data profil anggota (`identity_number` unik, `phone`, `address`, `join_date`, `expired_date`, `status`, `max_borrow_quota` min 1).
  - Bungkus dalam `DB::transaction()`: buat `User` dengan `'role' => 'Anggota'`, generate `member_code` unik otomatis (misal `ANG-2026-001`), lalu buat `Member`. Tangani pembersihan file avatar jika gagal.
- **`update()`**:
  - Perbarui data `User` (`name`, `email`, `password` opsional, `avatar` opsional) dan data `Member` dalam `DB::transaction()` dengan `Rule::unique` yang mengabaikan ID masing-masing.
- **`destroy()`**:
  - Cegah penghapusan jika anggota masih memiliki pinjaman aktif (`borrowed`/`overdue`) atau denda `unpaid` (validasi saat tabel terkait tersedia). Jika aman, hapus `User` (otomatis menghapus `Member` via `cascade`) beserta file avatar-nya.

### 3.4 Views & Sidebar (`resources/views/`)
- Buat `resources/views/members/` (`index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`) mengikuti tampilan form & tabel `resources/views/user/*`.
- Tambahkan menu **Anggota** di sidebar `resources/views/layouts/app.blade.php` khusus `Admin`.

### 3.5 Seeder Data Dummy (`id_ID`)
- Buat `MemberSeeder` (atau selaraskan dengan `UserSeeder`) agar setiap user dengan role `Anggota` memiliki record `members` yang valid dengan variasi status (`active` sebagai mayoritas, 1 `suspended`, 1 `inactive`) untuk mendukung pengujian aturan bisnis dan visualisasi data. Daftarkan di `DatabaseSeeder.php`.

---

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Setiap `Member` terhubung 1:1 dengan `User` ber-role `Anggota` (`user_id` unique).
2. Pembuatan dan pembaruan anggota dari halaman `Admin` menyinkronkan tabel `users` dan `members` secara atomik via `DB::transaction()`.
3. `member_code` ter-generate unik otomatis (`ANG-YYYY-XXX`) dan `max_borrow_quota` default `3`.
4. Seeder memastikan seluruh akun `Anggota` memiliki profil `members` dengan variasi status.
5. Feature Test Pest untuk RBAC dan CRUD `members` lulus 100%, serta `php artisan view:cache` dan Laravel Pint bersih.
