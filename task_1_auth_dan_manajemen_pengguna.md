# Task 1: Penyesuaian Autentikasi, Manajemen Pengguna (User), dan Dashboard Role

## 1. Instruksi Kepatuhan Wajib
Seluruh pengerjaan pada task ini—mulai dari struktur menu, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**wajib mematuhi `rule.md` (`rule.MD`)** serta **konsisten dengan pola dan konvensi kode existing** tanpa membuat pola baru.

Referensi pola existing yang wajib diikuti:
- **Model**: `app/Models/User.php` (Laravel 13 `#[Fillable([...])]`, `#[Hidden([...])]`, `casts()`).
- **Controller**: `app/Http/Controllers/UserController.php`, `DashboardController.php`, `AuthController.php` (Resource Controller 7 method, Route Model Binding, validasi Bahasa Indonesia, `try-catch` + `report($e)`, flash message `success`/`error`).
- **Middleware & Routing**: `app/Http/Middleware/RoleMiddleware.php` dan `routes/web.php`.
- **Views**: `resources/views/user/*`, `resources/views/dashboard/*`, dan `resources/views/layouts/app.blade.php` (komponen `<x-app>`, `.dash-card`, `.datatable`, `.dash-form`, `#detailModal`, `#deleteModal`, SweetAlert2, Chart.js).

---

## 2. Tujuan & Ruang Lingkup
Menyelaraskan sistem autentikasi, manajemen pengguna (`users`), hak akses berbasis role (RBAC), seeder, dan visualisasi dashboard bawaan template (`Superadmin` / `Admin`) agar sesuai dengan kebutuhan `PRD.md` yang menggunakan 2 role utama:
1. **`Admin`** (Pustakawan / Pengelola Perpustakaan)
2. **`Anggota`** (Siswa / Anggota Perpustakaan)

---

## 3. Rincian Pekerjaan Terukur

### 3.1 Penyesuaian Struktur Tabel `users` (Role)
- Perbarui definisi kolom `role` pada migrasi `database/migrations/0001_01_01_000000_create_users_table.php` (atau tambahkan migrasi penyesuaian jika diperlukan agar kompatibel dengan SQLite) dari `enum('role', ['Superadmin', 'Admin'])` menjadi `enum('role', ['Admin', 'Anggota'])` dengan default `'Anggota'`.
- Pastikan `app/Models/User.php` tetap menggunakan `#[Fillable(['name', 'email', 'password', 'avatar', 'role'])]` dan `#[Hidden(['password', 'remember_token'])]`.

### 3.2 Pembaruan Middleware, Routing & Hak Akses (`routes/web.php`)
- Pertahankan `RoleMiddleware` (`app/Http/Middleware/RoleMiddleware.php`) tanpa mengubah pola kerjanya (`role:Admin`).
- Pada `routes/web.php`:
  - Ubah grup `Route::middleware('role:Superadmin')` menjadi `Route::middleware('role:Admin')` untuk melindungi `Route::resource('/user', UserController::class)`.
  - Lindungi juga route `/setting` (`SettingController`) dengan middleware `role:Admin` sesuai matriks RBAC di `PRD.md` (Anggota tidak memiliki akses ke pengaturan aplikasi).
- Pada `resources/views/layouts/app.blade.php`:
  - Perbarui pengecekan sidebar dari `auth()->user()?->role === 'Superadmin'` menjadi `auth()->user()?->role === 'Admin'` untuk menu `User` dan `Setting`.
  - Pertahankan fitur *Quick Switch User* (`#switchUserForm` / `AuthController@switchUser`) agar tetap memudahkan pengujian perpindahan antar akun `Admin` dan `Anggota`.

### 3.3 Pembaruan Logika CRUD `UserController` & Views (`resources/views/user/*`)
- **`app/Http/Controllers/UserController.php`**:
  - Pada method `store()` dan `update()`, ubah aturan validasi `role` dari `'in:Superadmin,Admin'` menjadi `'in:Admin,Anggota'` dengan pesan validasi Bahasa Indonesia yang konsisten.
  - Pertahankan seluruh pola upload `avatar` ke disk `public` (`avatars`), penghapusan file lama saat `update`/`destroy`, pembersihan *orphan file* di `catch (Throwable $e)`, dan `report($e)`.
- **`resources/views/user/create.blade.php` & `resources/views/user/edit.blade.php`**:
  - Ubah opsi `<select id="inputRole" name="role">` dari `Superadmin` / `Admin` menjadi:
    - `Admin` (`Admin / Pustakawan`)
    - `Anggota` (`Anggota / Siswa`)
  - Pastikan `@selected(old('role', $user->role ?? '') == ...)` dan atribut Parsley.js tetap konsisten.
- **`resources/views/user/index.blade.php` & `resources/views/user/show.blade.php`**:
  - Pastikan kolom/tampilan `role` menampilkan role baru dengan rapi (opsional badge warna Bootstrap yang konsisten dengan tema NiceAdmin) tanpa mengubah struktur `.dash-table`, `#detailModal`, dan `#deleteModal`.

### 3.4 Pembaruan Seeder & Factory untuk Data Dummy Tiap Role
- **`database/factories/UserFactory.php`**:
  - Gunakan `fake('id_ID')` atau pertahankan konvensi factory yang ada dengan default `'role' => 'Anggota'`.
- **`database/seeders/UserSeeder.php`**:
  - Ganti akun dummy `Superadmin` menjadi akun **`Admin`** (Pustakawan) dan tambahkan beberapa akun dummy **`Anggota`** (Siswa/Anggota) dengan data realistis berbahasa Indonesia (misal 1–2 akun `Admin` dan minimal 5 akun `Anggota`) agar grafik dan statistik dashboard langsung terisi untuk visualisasi data.
- **`database/seeders/SettingSeeder.php`** (penyesuaian ringan identitas):
  - Sesuaikan `app_name`, `description`, `keywords`, dan `copyright` default agar merefleksikan **Sistem Informasi Perpustakaan** (tetap mengikuti struktur tabel `settings` existing).

### 3.5 Penyesuaian Visualisasi Data pada Dashboard (`DashboardController` & `dashboard/index.blade.php`)
- **`app/Http/Controllers/DashboardController.php`**:
  - Perbarui method `index()` untuk menghitung statistik berdasarkan role baru:
    - `totalUsers`: `User::count()`
    - `adminCount`: `User::where('role', 'Admin')->count()`
    - `anggotaCount`: `User::where('role', 'Anggota')->count()`
  - Pertahankan method `show()`, `edit()`, dan `update()` (profil pengguna pribadi) agar dapat digunakan oleh `Admin` maupun `Anggota`.
- **`resources/views/dashboard/index.blade.php`**:
  - Perbarui panel *Grafik User Berdasarkan Role* (`#userRoleChart` Chart.js doughnut), persentase, legend, dan 3 KPI card di Row 2 (`Total User`, `Admin`, `Anggota`) agar menampilkan data `$totalUsers`, `$adminCount`, dan `$anggotaCount` secara akurat.
  - Perbarui label dan script Chart.js (`labels: ["Admin", "Anggota"]`, `data: [{{ $adminCount }}, {{ $anggotaCount }}]`).

---

## 4. Kriteria Penerimaan (Acceptance Criteria)
1. Kolom `users.role` hanya menerima nilai `Admin` dan `Anggota`.
2. Pengguna dengan role `Admin` dapat mengakses menu `User` dan `Setting`, serta melakukan CRUD user dengan pilihan role `Admin` dan `Anggota`.
3. Pengguna dengan role `Anggota` mendapatkan HTTP `403` saat mencoba mengakses `/user` atau `/setting`, dan menu tersebut tidak tampil di sidebar.
4. `UserSeeder` menghasilkan data dummy untuk role `Admin` dan `Anggota`, dan dashboard menampilkan grafik serta KPI jumlah user per role secara akurat.
5. Feature Test Pest memverifikasi login, pembatasan role (`Admin` vs `Anggota`), CRUD `User`, dan tampilan Dashboard lulus 100%, serta `php artisan view:cache` dan Laravel Pint bersih.
