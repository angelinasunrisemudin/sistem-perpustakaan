# Product Requirements Document (PRD)
# Sistem Inventaris & Peminjaman Buku Perpustakaan

| Atribut Dokumen | Detail |
| :--- | :--- |
| **Nama Produk** | Sistem Inventaris & Peminjaman Buku Perpustakaan |
| **Versi Dokumen** | 1.0.0 |
| **Status** | Draft Final (Siap Implementasi) |
| **Tanggal** | 24 Desember 2026 |
| **Penyusun** | Senior Product Manager & Tech Lead |
| **Fondasi Teknis** | Laravel 13 (`^13.17`) + NiceAdmin Bootstrap + SQLite (`id_ID`, `Asia/Makassar`) |

---

## 1. Ringkasan Eksekutif & Visi Produk

### 1.1 Latar Belakang
Pengelolaan perpustakaan sekolah, kampus, maupun instansi sering menghadapi kendala pencatatan manual: ketidaksesuaian jumlah stok fisik buku dengan katalog, kode inventaris eksemplar yang tidak terlacak, keterlambatan pengembalian yang tidak terpantau, perhitungan denda yang rawan human-error, serta tidak adanya transparansi ketersediaan buku bagi anggota/siswa.

**Sistem Inventaris & Peminjaman Buku Perpustakaan** hadir sebagai aplikasi web terintegrasi untuk mendigitalisasi seluruh siklus operasional perpustakaan—mulai dari pendataan master judul dan pelacakan tiap eksemplar fisik, manajemen keanggotaan, sirkulasi peminjaman dan pengembalian, kalkulasi denda keterlambatan secara otomatis, reservasi buku secara online, hingga ulasan dan rating buku oleh anggota.

### 1.2 Visi & Tujuan Produk
1. **Akurasi Inventaris Real-Time**: Memisahkan konsep *master judul buku* (`books`) dan *eksemplar fisik* (`book_copies`) sehingga setiap unit buku memiliki kode inventaris unik, status ketersediaan, dan riwayat kondisi yang akurat.
2. **Otomatisasi Sirkulasi & Denda**: Mengotomatiskan validasi kuota pinjam, penentuan tanggal jatuh tempo, serta perhitungan denda keterlambatan berbasis zona waktu `Asia/Makassar` (WITA).
3. **Layanan Mandiri Anggota (Self-Service)**: Memberikan portal bagi anggota/siswa untuk menelusuri katalog, memantau ketersediaan stok, melakukan reservasi buku online, mengecek riwayat peminjaman dan denda pribadi, serta memberikan ulasan buku.
4. **Kepatuhan Standar Kode**: Dibangun di atas fondasi template `laravel-nicedash` (Laravel 13 + NiceAdmin Bootstrap) dengan konvensi CRUD, keamanan, dan UX yang seragam.

### 1.3 Metrik Keberhasilan (KPI)
| Metrik | Target |
| :--- | :--- |
| **Akurasi Stok Fisik vs Sistem** | ≥ 99% kesesuaian saat stock opname |
| **Kecepatan Proses Sirkulasi** | < 15 detik per transaksi peminjaman/pengembalian |
| **Otomatisasi Perhitungan Denda** | 100% denda keterlambatan terhitung otomatis tanpa input manual |
| **Adopsi Layanan Mandiri Anggota** | ≥ 70% pencarian katalog & reservasi dilakukan mandiri oleh anggota |

---

## 2. Fondasi Teknologi & Konfigurasi Sistem

Aplikasi dibangun di atas repository Laravel 13 yang sudah tersedia (`laravel-nicedash`) dengan spesifikasi wajib berikut:

| Komponen | Spesifikasi |
| :--- | :--- |
| **Framework & Bahasa** | Laravel 13 (`laravel/framework ^13.17`), PHP `^8.3` |
| **Template UI** | NiceAdmin Bootstrap (`resources/views/layouts/app.blade.php`, `guest.blade.php`, `default.blade.php`), Bootstrap Icons, DataTables / tabel responsif, SweetAlert2 untuk notifikasi global |
| **Database** | SQLite (`database/database.sqlite`) dengan `PRAGMA foreign_keys = ON` |
| **Lokalisasi & Waktu** | `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, `APP_TIMEZONE=Asia/Makassar` (WITA / UTC+8) |
| **Konvensi Kode** | Mengacu pada `rule.MD`: Laravel 13 `#[Fillable]` & `#[Hidden]` attributes, `casts()`, Resource Controller 7 method + Route Model Binding, validasi berbahasa Indonesia, `try-catch` dengan `report($e)` tanpa mengekspos error mentah ke user |
| **Testing** | Pest PHP (`^5.3`) & Laravel Pint (`^1.27`) |

---

## 3. Role Pengguna & Matriks Hak Akses (RBAC)

Sistem memiliki **2 role utama** yang dikelola melalui kolom `users.role` dan middleware `RoleMiddleware` (`role:Admin` dan `role:Anggota`):

> **Catatan Penyesuaian Template Bawaan**: Pada migrasi awal bawaan `0001_01_01_000000_create_users_table.php`, kolom `users.role` menggunakan `enum('role', ['Superadmin', 'Admin'])`. Pada implementasi sistem perpustakaan ini, nilai role disesuaikan menjadi `['Admin', 'Anggota']` (atau melalui migrasi penyesuaian tabel `users` tanpa menambah tabel baru) agar selaras dengan 2 role utama aplikasi.

### 3.1 Deskripsi Persona Role
1. **Admin / Pustakawan (`Admin`)**
   - Bertanggung jawab atas pengelolaan operasional perpustakaan sehari-hari.
   - Memiliki akses penuh terhadap master data (kategori, penulis, penerbit, buku, eksemplar fisik), manajemen akun & profil anggota, transaksi peminjaman & pengembalian, pengelolaan denda, pemrosesan reservasi, moderasi ulasan, pengaturan aplikasi (`settings`), dan laporan.
2. **Anggota / Siswa (`Anggota`)**
   - Pengguna akhir (siswa/mahasiswa/anggota terdaftar) yang meminjam koleksi perpustakaan.
   - Hanya dapat mengakses katalog buku, membuat/membatalkan reservasi miliknya, melihat riwayat peminjaman dan denda miliknya sendiri, memperbarui profil pribadi, serta menulis/mengubah ulasan buku yang pernah dipinjamnya.

### 3.2 Matriks Hak Akses (RBAC)

| Modul / Fitur | Admin / Pustakawan (`Admin`) | Anggota / Siswa (`Anggota`) |
| :--- | :---: | :---: |
| **Dashboard Statistik** | Statistik global perpustakaan | Ringkasan pinjaman, reservasi & denda pribadi |
| **Master Kategori, Penulis, Penerbit** | CRUD Penuh | Hanya Lihat (filter katalog) |
| **Master Judul Buku (`books`)** | CRUD Penuh | Hanya Lihat (katalog & detail) |
| **Eksemplar Fisik (`book_copies`)** | CRUD Penuh & ubah kondisi | Lihat status ketersediaan agregat/unit |
| **Manajemen Anggota (`members`) & User (`users`)** | CRUD Penuh & aktivasi/blokir | Lihat & edit profil pribadi terbatas |
| **Transaksi Peminjaman & Pengembalian (`borrowings`)** | Buat, proses kembali, perpanjang, lihat semua | Lihat riwayat & status milik sendiri |
| **Denda Keterlambatan (`fines`)** | Lihat semua, tandai lunas, hapus/waive | Lihat tagihan & riwayat denda milik sendiri |
| **Reservasi Buku Online (`book_reservations`)** | Lihat semua, setujui/siapkan, batalkan, konversi ke pinjaman | Buat reservasi, lihat & batalkan milik sendiri |
| **Ulasan & Rating Buku (`book_reviews`)** | Lihat semua, moderasi/sembunyikan/hapus | Buat, edit, hapus ulasan milik sendiri |
| **Laporan & Pengaturan (`settings`)** | Akses penuh | Tidak ada akses |

---

## 4. Kebutuhan Fungsional (Functional Requirements)

### 4.1 Autentikasi & Dashboard
- **FR-01 (Autentikasi)**: Pengguna login menggunakan `email` dan `password` melalui halaman login NiceAdmin (`layouts/guest.blade.php`). Sistem mengarahkan ke dashboard sesuai role (`Admin` atau `Anggota`).
- **FR-02 (Dashboard Admin)**: Menampilkan KPI ringkas: total judul buku, total eksemplar tersedia vs dipinjam, jumlah peminjaman aktif, jumlah peminjaman jatuh tempo/terlambat hari ini, total denda belum lunas, daftar reservasi `pending`, serta grafik tren peminjaman bulanan.
- **FR-03 (Dashboard Anggota)**: Menampilkan jumlah buku sedang dipinjam, tanggal jatuh tempo terdekat, total denda belum dibayar, status reservasi aktif, serta rekomendasi/buku populer berdasarkan rating.

### 4.2 Master Data Katalog (`categories`, `authors`, `publishers`)
- **FR-04 (Kategori Buku)**: Admin dapat mengelola kategori buku (contoh: *Teknologi Informasi*, *Sastra Indonesia*, *Sains*, *Sejarah*) lengkap dengan `slug` unik dan deskripsi. Kategori tidak dapat dihapus jika masih memiliki relasi aktif ke `books` (atau dicegah dengan pesan ramah).
- **FR-05 (Data Penulis)**: Admin dapat mengelola data penulis (`name`, `bio`, `nationality`, `birth_year`) untuk memudahkan pengelompokan karya dan pencarian buku berdasarkan penulis.
- **FR-06 (Data Penerbit)**: Admin dapat mengelola data penerbit (`name`, `address`, `phone`, `email`, `website`) sebagai atribut bibliografi buku.

### 4.3 Master Judul Buku & Inventaris Eksemplar (`books`, `book_copies`)
- **FR-07 (Master Judul Buku)**: Admin dapat mengelola data bibliografi buku: `title`, `slug`, `isbn` (unik, opsional untuk buku lama/lokal), `category_id`, `author_id`, `publisher_id`, `publication_year`, `pages`, `language`, `synopsis`, `cover_image` (upload ke `storage/public/books`), dan `shelf_location` (kode rak).
- **FR-08 (Inventaris Eksemplar Fisik)**: Setiap judul pada `books` memiliki satu atau banyak unit fisik di `book_copies`. Admin dapat menambah eksemplar (satuan maupun batch/generate kode otomatis) dengan atribut:
  - `inventory_code` unik (contoh: `INV-2026-0001`) sebagai nomor induk/barcode fisik.
  - `condition`: `good` (Baik), `fair` (Cukup/Lecet), `damaged` (Rusak).
  - `status`: `available` (Tersedia), `borrowed` (Dipinjam), `reserved` (Dipesan/Disiapkan), `maintenance` (Perbaikan), `lost` (Hilang).
  - `acquired_date` & `notes`.
- **FR-09 (Katalog Buku untuk Anggota)**: Anggota dapat mencari buku berdasarkan judul, ISBN, penulis, kategori, atau penerbit; melihat detail sinopsis, lokasi rak, jumlah eksemplar tersedia (`available`), serta rata-rata rating dan ulasan dari anggota lain.

### 4.4 Manajemen Anggota (`members` ↔ `users`)
- **FR-10 (Registrasi & Profil Anggota)**: Admin dapat mendaftarkan anggota baru dengan membuat akun pada `users` (role `Anggota`) sekaligus profil keanggotaan pada `members` (`user_id` 1:1 unik, `member_code` unik seperti `ANG-2026-001`, `identity_number` seperti NIS/NIM/NIK, `phone`, `address`, `join_date`, `expired_date`, `status`: `active` / `suspended` / `inactive`, `max_borrow_quota`).
- **FR-11 (Status Keanggotaan)**: Anggota berstatus `suspended` atau `inactive` tidak dapat melakukan peminjaman baru maupun reservasi baru hingga diaktifkan kembali oleh Admin.

### 4.5 Transaksi Peminjaman & Pengembalian (`borrowings`)
- **FR-12 (Peminjaman Buku)**: Admin mencatat transaksi peminjaman dengan memilih `member_id` dan `book_copy_id` (hanya eksemplar berstatus `available`, atau `reserved` milik anggota yang bersangkutan).
  - Sistem memvalidasi:
    1. Status anggota adalah `active` dan belum melewati `expired_date`.
    2. Anggota tidak memiliki denda berstatus `unpaid` (belum lunas).
    3. Jumlah pinjaman aktif anggota (`status = 'borrowed'` / `'overdue'`) belum mencapai `max_borrow_quota`.
    4. Eksemplar tersedia untuk dipinjam.
  - Sistem otomatis mengisi `borrowing_code` (contoh: `BRW-20261224-0001`), `borrowed_at` (waktu `Asia/Makassar`), `due_date` (default +7 hari), `processed_by` (`user_id` Admin), dan mengubah status `book_copies.status` menjadi `borrowed`.
- **FR-13 (Pengembalian Buku)**: Admin memproses pengembalian pada transaksi aktif:
  - Mengisi `returned_at` (waktu saat ini di `Asia/Makassar`), `return_condition` (`good`, `fair`, `damaged`, `lost`), dan mengubah `borrowings.status` menjadi `returned` (atau `lost` jika buku dinyatakan hilang).
  - Jika kondisi kembali baik/cukup, `book_copies.status` kembali menjadi `available` (atau `reserved` jika ada antrean reservasi aktif yang dialokasikan, atau `maintenance`/`lost` jika rusak/hilang).
- **FR-14 (Perpanjangan Peminjaman)**: Admin dapat memperpanjang `due_date` maksimal 1 kali (misal +7 hari) selama buku belum terlambat dan tidak sedang direservasi oleh anggota lain.
- **FR-15 (Riwayat Peminjaman Anggota)**: Anggota dapat melihat daftar buku yang sedang dipinjam (lengkap dengan hitung mundur jatuh tempo) dan riwayat peminjaman terdahulu.

### 4.6 Denda Keterlambatan Otomatis (`fines`)
- **FR-16 (Kalkulasi Denda Otomatis)**:
  - Saat proses pengembalian (`returned_at > due_date`) atau saat pengecekan harian/tampilan transaksi aktif yang melewati `due_date`, sistem menghitung `late_days` berdasarkan selisih hari kalender pada zona waktu `Asia/Makassar`.
  - Tarif denda keterlambatan standar: misalnya **Rp 1.000 / hari / eksemplar** (dapat dikonfigurasi di level aplikasi/konstanta).
  - Sistem otomatis membuat record pada tabel `fines` dengan `borrowing_id`, `member_id`, `fine_type` (`late`, `damaged`, `lost`), `late_days`, `daily_rate`, `amount`, dan `status = 'unpaid'`.
- **FR-17 (Pelunasan & Pembebasan Denda)**: Admin dapat mencatat pembayaran denda (`status = 'paid'`, `paid_at`, `paid_by` Admin, `payment_notes`) atau melakukan pembebasan denda (`status = 'waived'`) dengan alasan tercatat.
- **FR-18 (Transparansi Denda Anggota)**: Anggota dapat melihat rincian denda miliknya (jumlah hari terlambat, nominal, status lunas/belum lunas).

### 4.7 Reservasi / Booking Buku Online (`book_reservations`)
- **FR-19 (Pengajuan Reservasi)**: Anggota dapat memesan buku (`book_id`) secara online melalui katalog, terutama ketika seluruh eksemplar sedang dipinjam atau untuk mengamankan stok agar dapat diambil di perpustakaan.
  - Anggota tidak boleh memiliki lebih dari 1 reservasi aktif (`pending` / `ready`) untuk judul buku yang sama.
- **FR-20 (Pemrosesan Reservasi oleh Admin)**:
  - Ketika buku tersedia atau dikembalikan, Admin dapat menandai reservasi menjadi `ready` dan mengaitkan `book_copy_id` tertentu (`book_copies.status = 'reserved'`), dengan batas waktu pengambilan (`expires_at`, misal 2x24 jam).
  - Jika anggota datang mengambil, Admin mengonversi reservasi menjadi transaksi `borrowings` dan status reservasi menjadi `fulfilled`.
  - Jika melewati `expires_at` tidak diambil, status berubah menjadi `expired` dan eksemplar dilepas kembali ke `available`.
  - Anggota maupun Admin dapat membatalkan reservasi (`cancelled`).

### 4.8 Ulasan & Rating Buku (`book_reviews`)
- **FR-21 (Pemberian Ulasan & Rating)**: Anggota dapat memberikan `rating` (skala 1–5) dan `review` (teks ulasan) pada halaman detail buku.
  - Satu anggota hanya dapat memberikan **1 ulasan per judul buku** (`unique(book_id, member_id)`), namun dapat memperbarui ulasannya sendiri.
  - Sistem menandai apakah pengulas pernah meminjam buku tersebut (`is_verified_borrower` atau validasi bahwa hanya anggota yang pernah meminjam/mengembalikan buku yang boleh mengulas).
- **FR-22 (Moderasi Ulasan)**: Admin dapat menyembunyikan (`is_visible = false`) atau menghapus ulasan yang mengandung kata-kata tidak pantas/spam.

### 4.9 Laporan & Pengaturan
- **FR-23 (Laporan Perpustakaan)**: Admin dapat melihat dan mencetak/mengekspor laporan:
  1. Laporan Inventaris Buku & Kondisi Eksemplar.
  2. Laporan Sirkulasi Peminjaman & Pengembalian (filter rentang tanggal).
  3. Laporan Keterlambatan & Pemasukan Denda.
  4. Laporan Buku Terpopuler & Anggota Paling Aktif.
- **FR-24 (Pengaturan Aplikasi)**: Menggunakan tabel bawaan `settings` untuk mengatur nama perpustakaan (`app_name`), copyright, deskripsi, keywords, dan logo pada header/login NiceAdmin.

---

## 5. Aturan Bisnis & Alur Kerja (Business Rules & State Machine)

### 5.1 Aturan Bisnis Utama
1. **Zona Waktu Tunggal**: Seluruh timestamp transaksi (`borrowed_at`, `due_date`, `returned_at`, `reserved_at`, `expires_at`, `paid_at`) menggunakan zona waktu `Asia/Makassar` (WITA). Penentuan keterlambatan dihitung per pergantian hari (00:00 WITA).
2. **Kuota & Durasi Pinjam**:
   - Default kuota pinjam per anggota: **3 eksemplar** bersamaan (`members.max_borrow_quota = 3`).
   - Default lama peminjaman: **7 hari kalender**.
   - Maksimal perpanjangan: **1 kali** (+7 hari).
3. **Rumus Denda Keterlambatan**:
   $$\text{late\_days} = \max(0, \text{selisih\_hari}(\text{due\_date}, \text{returned\_at}))$$
   $$\text{amount} = \text{late\_days} \times \text{daily\_rate}$$
   Jika anggota belum melunasi denda (`fines.status = 'unpaid'`), sistem memblokir peminjaman baru dan reservasi baru.

### 5.2 Siklus Status Entitas
- **`book_copies.status`**: `available` ↔ `borrowed` | `reserved` | `maintenance` | `lost`
- **`borrowings.status`**: `borrowed` → `returned` | (`overdue` → `returned` | `lost`)
- **`fines.status`**: `unpaid` → `paid` | `waived`
- **`book_reservations.status`**: `pending` → `ready` → `fulfilled` | `expired` | `cancelled`

### 5.3 Diagram Alur Sirkulasi & Denda Otomatis

```mermaid
flowchart TD
    A[Anggota Pilih Buku di Katalog] --> B{Stok Eksemplar Tersedia?}
    B -- Ya, Pinjam Langsung di Meja --> C[Admin Input Peminjaman]
    B -- Tidak / Booking Online --> D[Anggota Buat Reservasi: pending]
    D --> E[Admin Siapkan Eksemplar: ready + expires_at]
    E --> F{Diambil Sebelum Expired?}
    F -- Tidak --> G[Reservasi: expired, Stok: available]
    F -- Ya --> C
    C --> H{Validasi: Anggota Active, Kuota Cukup, Tidak Ada Denda Unpaid?}
    H -- Gagal --> I[Tolak Transaksi + Tampilkan Pesan]
    H -- Lolos --> J[Buat borrowings: borrowed, Stok: borrowed]
    J --> K[Admin Proses Pengembalian]
    K --> L{returned_at > due_date?}
    L -- Tidak --> M[borrowings: returned, Stok: available/kondisi]
    L -- Ya --> N[Hitung late_days x daily_rate]
    N --> O[Buat fines: unpaid otomatis]
    O --> M
    O --> P[Admin Terima Pembayaran: fines -> paid]
```

---

## 6. Skema Data & Arsitektur

Arsitektur basis data menggunakan **SQLite** dengan `PRAGMA foreign_keys = ON`. Sesuai persyaratan sistem, selain tabel bawaan template (`users` dan `settings`, serta tabel sistem Laravel `sessions`, `cache`, `jobs`, `password_reset_tokens`), sistem ini memiliki **TEPAT 10 tabel baru**.

### 6.1 Penjelasan Naratif Skema Data & Arsitektur

#### A. Tabel Bawaan Template (Dipertahankan)
1. **`users`**: Menyimpan kredensial autentikasi (`id`, `name`, `email`, `password`, `avatar`, `role`, `email_verified_at`, `remember_token`, `timestamps`). Kolom `role` disesuaikan menjadi `'Admin'` (Pustakawan) dan `'Anggota'` (Siswa/Anggota).
2. **`settings`**: Menyimpan identitas aplikasi (`app_name`, `copyright`, `keywords`, `description`, `logo`, `timestamps`) untuk tampilan NiceAdmin.

#### B. Penjelasan Naratif 10 Tabel Baru

1. **`categories` (Kategori Buku)**
   Tabel referensi untuk mengelompokkan buku berdasarkan subjek atau genre. Memiliki `slug` unik untuk URL katalog yang bersih serta mendukung pencegahan penghapusan jika masih memiliki buku terkait (`RESTRICT` pada foreign key di `books`).

2. **`authors` (Data Penulis)**
   Menyimpan informasi penulis buku (`name`, `bio`, `nationality`, `birth_year`). Dipisahkan ke tabel sendiri agar tidak terjadi duplikasi penulisan nama penulis di banyak judul buku dan memudahkan filter katalog per penulis.

3. **`publishers` (Data Penerbit)**
   Menyimpan informasi penerbit buku (`name`, `address`, `phone`, `email`, `website`). Mendukung konsistensi data bibliografi dan pelacakan koleksi berdasarkan penerbit.

4. **`books` (Master Judul Buku)**
   Menyimpan metadata bibliografi tingkat judul (`title`, `slug`, `isbn`, `publication_year`, `pages`, `language`, `synopsis`, `cover_image`, `shelf_location`) dan berelasi *Many-to-One* ke `categories`, `authors`, dan `publishers`. Tabel ini **tidak menyimpan angka stok manual**; jumlah stok dihitung secara akurat dari agregasi tabel `book_copies`.

5. **`book_copies` (Eksemplar / Stok Fisik & Kode Inventaris)**
   Merepresentasikan setiap unit fisik buku yang dimiliki perpustakaan (`book_id`, `inventory_code` unik, `condition`, `status`, `acquired_date`, `notes`). Pemisahan `books` dan `book_copies` memungkinkan pelacakan akurat apabila satu judul memiliki 5 eksemplar fisik dengan kondisi dan status peminjaman yang berbeda-beda.

6. **`members` (Data Anggota Perpustakaan)**
   Terhubung *One-to-One* dengan tabel `users` (`user_id` unik dengan `ON DELETE CASCADE`). Menyimpan atribut spesifik keanggotaan perpustakaan (`member_code` unik, `identity_number` seperti NIS/NIM, `phone`, `address`, `join_date`, `expired_date`, `status`, `max_borrow_quota`). Pemisahan ini menjaga tabel `users` tetap ramping khusus untuk autentikasi.

7. **`borrowings` (Transaksi Peminjaman & Pengembalian)**
   Mencatat setiap siklus peminjaman satu eksemplar fisik (`book_copy_id`) oleh satu anggota (`member_id`), diproses oleh pustakawan (`processed_by` merujuk ke `users.id`), dan opsional terkait dengan reservasi (`reservation_id`). Menyimpan `borrowing_code`, `borrowed_at`, `due_date`, `returned_at`, `extended_count`, `return_condition`, `status`, serta `notes`.

8. **`fines` (Denda Keterlambatan Otomatis)**
   Terhubung ke `borrowings` (`borrowing_id`) dan `members` (`member_id`), serta mencatat petugas yang memverifikasi pembayaran (`paid_by` merujuk ke `users.id` nullable). Menyimpan `fine_type` (`late`, `damaged`, `lost`), `late_days`, `daily_rate`, `amount`, `status` (`unpaid`, `paid`, `waived`), `paid_at`, dan `notes`. Denda keterlambatan dibuat otomatis oleh sistem ketika transaksi melewati jatuh tempo.

9. **`book_reservations` (Booking / Reservasi Buku Online)**
   Mencatat antrean atau pemesanan buku secara online oleh `member_id` terhadap judul `book_id`, serta `book_copy_id` (nullable, diisi saat pustakawan mengalokasikan unit fisik dengan status `ready`). Menyimpan `reservation_code`, `reserved_at`, `expires_at`, `status` (`pending`, `ready`, `fulfilled`, `cancelled`, `expired`), dan `notes`.

10. **`book_reviews` (Ulasan dan Rating Buku)**
    Menyimpan ulasan teks dan rating bintang (`1–5`) dari `member_id` untuk `book_id`. Menggunakan *unique composite index* `(book_id, member_id)` agar satu anggota hanya dapat memberi satu ulasan per judul buku, serta flag `is_visible` untuk moderasi oleh Admin.

---

#### C. Spesifikasi Kolom Detail (10 Tabel Baru)

| No | Nama Tabel | Kolom Utama, Tipe Data & Constraint | Indeks & Foreign Key |
| :--- | :--- | :--- | :--- |
| **1** | `categories` | `id` (PK), `name` (string 100, unique), `slug` (string 120, unique), `description` (text, nullable), `timestamps` | Index: `slug` |
| **2** | `authors` | `id` (PK), `name` (string 150), `nationality` (string 80, nullable), `birth_year` (smallInteger, nullable), `bio` (text, nullable), `timestamps` | Index: `name` |
| **3** | `publishers` | `id` (PK), `name` (string 150, unique), `address` (text, nullable), `phone` (string 30, nullable), `email` (string 120, nullable), `website` (string 255, nullable), `timestamps` | Index: `name` |
| **4** | `books` | `id` (PK), `category_id` (FK), `author_id` (FK), `publisher_id` (FK), `title` (string 255), `slug` (string 255, unique), `isbn` (string 20, unique, nullable), `publication_year` (smallInteger, nullable), `pages` (integer, nullable), `language` (string 50, default `'Indonesia'`), `shelf_location` (string 50, nullable), `synopsis` (text, nullable), `cover_image` (string 255, nullable), `timestamps` | FK: `category_id` → `categories.id` (restrict), `author_id` → `authors.id` (restrict), `publisher_id` → `publishers.id` (restrict); Index: `title`, `isbn` |
| **5** | `book_copies` | `id` (PK), `book_id` (FK), `inventory_code` (string 50, unique), `condition` (enum: `good`, `fair`, `damaged`, default `'good'`), `status` (enum: `available`, `borrowed`, `reserved`, `maintenance`, `lost`, default `'available'`), `acquired_date` (date, nullable), `notes` (text, nullable), `timestamps` | FK: `book_id` → `books.id` (cascade); Index: `inventory_code`, `(book_id, status)` |
| **6** | `members` | `id` (PK), `user_id` (FK, unique), `member_code` (string 30, unique), `identity_number` (string 50, unique, nullable), `phone` (string 20, nullable), `address` (text, nullable), `join_date` (date), `expired_date` (date, nullable), `status` (enum: `active`, `suspended`, `inactive`, default `'active'`), `max_borrow_quota` (unsignedTinyInteger, default `3`), `timestamps` | FK: `user_id` → `users.id` (cascade); Index: `member_code`, `status` |
| **7** | `borrowings` | `id` (PK), `borrowing_code` (string 40, unique), `member_id` (FK), `book_copy_id` (FK), `processed_by` (FK), `reservation_id` (FK, nullable), `borrowed_at` (datetime), `due_date` (date), `returned_at` (datetime, nullable), `extended_count` (unsignedTinyInteger, default `0`), `return_condition` (enum: `good`, `fair`, `damaged`, `lost`, nullable), `status` (enum: `borrowed`, `returned`, `overdue`, `lost`, default `'borrowed'`), `notes` (text, nullable), `timestamps` | FK: `member_id` → `members.id` (restrict), `book_copy_id` → `book_copies.id` (restrict), `processed_by` → `users.id` (restrict), `reservation_id` → `book_reservations.id` (nullOnDelete); Index: `(member_id, status)`, `due_date` |
| **8** | `fines` | `id` (PK), `borrowing_id` (FK), `member_id` (FK), `paid_by` (FK, nullable), `fine_type` (enum: `late`, `damaged`, `lost`, default `'late'`), `late_days` (unsignedInteger, default `0`), `daily_rate` (unsignedInteger, default `1000`), `amount` (unsignedInteger), `status` (enum: `unpaid`, `paid`, `waived`, default `'unpaid'`), `paid_at` (datetime, nullable), `notes` (text, nullable), `timestamps` | FK: `borrowing_id` → `borrowings.id` (cascade), `member_id` → `members.id` (restrict), `paid_by` → `users.id` (nullOnDelete); Index: `(member_id, status)` |
| **9** | `book_reservations` | `id` (PK), `reservation_code` (string 40, unique), `member_id` (FK), `book_id` (FK), `book_copy_id` (FK, nullable), `reserved_at` (datetime), `expires_at` (datetime, nullable), `status` (enum: `pending`, `ready`, `fulfilled`, `cancelled`, `expired`, default `'pending'`), `notes` (text, nullable), `timestamps` | FK: `member_id` → `members.id` (cascade), `book_id` → `books.id` (cascade), `book_copy_id` → `book_copies.id` (nullOnDelete); Index: `(book_id, status)`, `(member_id, status)` |
| **10** | `book_reviews` | `id` (PK), `book_id` (FK), `member_id` (FK), `rating` (unsignedTinyInteger), `review` (text, nullable), `is_visible` (boolean, default `true`), `timestamps` | FK: `book_id` → `books.id` (cascade), `member_id` → `members.id` (cascade); Unique: `(book_id, member_id)` |

---

### 6.2 Visualisasi Entity Relationship Diagram (ERD)

Diagram berikut memvisualisasikan seluruh **10 tabel baru** beserta keterhubungannya dengan tabel bawaan `users` (catatan: tabel bawaan `settings` berdiri independen sebagai konfigurasi global aplikasi).

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        string avatar
        enum role "Admin | Anggota"
    }

    members {
        bigint id PK
        bigint user_id FK,UK
        string member_code UK
        string identity_number UK
        string phone
        date join_date
        date expired_date
        enum status "active | suspended | inactive"
        tinyint max_borrow_quota
    }

    categories {
        bigint id PK
        string name UK
        string slug UK
        text description
    }

    authors {
        bigint id PK
        string name
        string nationality
        smallint birth_year
        text bio
    }

    publishers {
        bigint id PK
        string name UK
        text address
        string phone
        string email
    }

    books {
        bigint id PK
        bigint category_id FK
        bigint author_id FK
        bigint publisher_id FK
        string title
        string slug UK
        string isbn UK
        smallint publication_year
        string shelf_location
        string cover_image
    }

    book_copies {
        bigint id PK
        bigint book_id FK
        string inventory_code UK
        enum condition "good | fair | damaged"
        enum status "available | borrowed | reserved | maintenance | lost"
        date acquired_date
    }

    borrowings {
        bigint id PK
        string borrowing_code UK
        bigint member_id FK
        bigint book_copy_id FK
        bigint processed_by FK
        bigint reservation_id FK
        datetime borrowed_at
        date due_date
        datetime returned_at
        tinyint extended_count
        enum status "borrowed | returned | overdue | lost"
    }

    fines {
        bigint id PK
        bigint borrowing_id FK
        bigint member_id FK
        bigint paid_by FK
        enum fine_type "late | damaged | lost"
        int late_days
        int daily_rate
        int amount
        enum status "unpaid | paid | waived"
        datetime paid_at
    }

    book_reservations {
        bigint id PK
        string reservation_code UK
        bigint member_id FK
        bigint book_id FK
        bigint book_copy_id FK
        datetime reserved_at
        datetime expires_at
        enum status "pending | ready | fulfilled | cancelled | expired"
    }

    book_reviews {
        bigint id PK
        bigint book_id FK
        bigint member_id FK
        tinyint rating "1-5"
        text review
        boolean is_visible
    }

    users ||--o| members : "memiliki profil"
    users ||--o{ borrowings : "memproses (processed_by)"
    users ||--o{ fines : "memverifikasi bayar (paid_by)"

    categories ||--o{ books : "mengelompokkan"
    authors ||--o{ books : "menulis"
    publishers ||--o{ books : "menerbitkan"

    books ||--o{ book_copies : "memiliki unit fisik"
    books ||--o{ book_reservations : "direservasi"
    books ||--o{ book_reviews : "mendapat ulasan"

    members ||--o{ borrowings : "meminjam"
    members ||--o{ fines : "dikenakan"
    members ||--o{ book_reservations : "mengajukan"
    members ||--o{ book_reviews : "menulis"

    book_copies ||--o{ borrowings : "dipinjam pada"
    book_copies ||--o{ book_reservations : "dialokasikan ke"
    book_reservations ||--o| borrowings : "dikonversi menjadi"
    borrowings ||--o{ fines : "menghasilkan"
```

---

## 7. Arsitektur Aplikasi & Peta Implementasi

### 7.1 Konvensi Struktur Laravel 13 (`laravel-nicedash`)
Mengikuti `rule.MD`:
- **Models (`app/Models/`)**:
  `Category`, `Author`, `Publisher`, `Book`, `BookCopy`, `Member`, `Borrowing`, `Fine`, `BookReservation`, `BookReview`. Seluruhnya menggunakan attribute `#[Fillable([...])]` dan method `casts()`.
- **Controllers (`app/Http/Controllers/`)**:
  Menggunakan Resource Controller standar (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan Route Model Binding, validasi pesan Bahasa Indonesia, `DB::transaction()` untuk operasi lintas tabel (peminjaman, pengembalian + denda otomatis, konversi reservasi), dan penanganan error aman (`try-catch` + `report($e)`).
- **Views (`resources/views/`)**:
  Menggunakan layout NiceAdmin (`layouts/app.blade.php`), dengan menu sidebar terkelompok berdasarkan role (`Admin` vs `Anggota`).
- **Automated Fine & Reservation Expiry**:
  Dapat dijalankan melalui Service Class (`App\Services\BorrowingService`, `App\Services\FineService`, `App\Services\ReservationService`) yang dipanggil saat transaksi berlangsung serta melalui Artisan Command terjadwal (`php artisan library:sync-overdue`) setiap hari pukul 00:05 WITA (`Asia/Makassar`).

### 7.2 Rancangan Rute Utama (`routes/web.php`)
- **Grup `auth`** (Admin & Anggota):
  - `GET /dashboard` — Dashboard sesuai role
  - `GET /katalog` & `GET /katalog/{book:slug}` — Katalog buku & detail ketersediaan + ulasan
  - `POST /katalog/{book}/review` — Tambah/update ulasan anggota
  - `GET /reservasi-saya`, `POST /reservasi-saya`, `PATCH /reservasi-saya/{reservation}/cancel` — Reservasi mandiri anggota
  - `GET /peminjaman-saya` & `GET /denda-saya` — Riwayat pribadi anggota
- **Grup `auth` + `role:Admin`**:
  - `Route::resource('/categories', CategoryController::class)`
  - `Route::resource('/authors', AuthorController::class)`
  - `Route::resource('/publishers', PublisherController::class)`
  - `Route::resource('/books', BookController::class)`
  - `Route::resource('/book-copies', BookCopyController::class)`
  - `Route::resource('/members', MemberController::class)`
  - `Route::resource('/borrowings', BorrowingController::class)` + aksi `return` & `extend`
  - `Route::resource('/fines', FineController::class)` + aksi `pay` & `waive`
  - `Route::resource('/reservations', BookReservationController::class)` + aksi `ready`, `fulfill`, `cancel`
  - `Route::resource('/reviews', BookReviewController::class)->only(['index', 'update', 'destroy'])`
  - `GET /reports/*` — Laporan inventaris, sirkulasi, dan denda
  - `Route::resource('/user', UserController::class)` & `/setting`

### 7.3 Kebutuhan Non-Fungsional
1. **Keamanan**: Proteksi CSRF pada semua form, `RoleMiddleware` di level route, pengecekan kepemilikan data (*authorization policy*) agar Anggota tidak dapat mengakses ID peminjaman/denda/reservasi anggota lain melalui manipulasi URL, serta sanitasi upload gambar (`mimes:jpg,jpeg,png,webp|max:1024`).
2. **Konsistensi Data SQLite**: Semua operasi yang memodifikasi lebih dari satu tabel (misal: simpan `borrowings` + ubah `book_copies.status`, atau simpan `returned_at` + buat `fines` + ubah `book_copies.status`) wajib dibungkus `DB::transaction()`.
3. **Kualitas Kode & Pengujian**: Setiap fitur inti memiliki Feature Test menggunakan Pest PHP untuk memverifikasi RBAC, validasi kuota pinjam, kalkulasi denda otomatis `Asia/Makassar`, dan alur reservasi.

---

## 8. Roadmap Implementasi

| Fase | Ruang Lingkup Pekerjaan | Deliverables |
| :--- | :--- | :--- |
| **Fase 1: Fondasi & Skema Data** | Penyesuaian `users.role`, pembuatan 10 migrasi tabel baru, 10 Model Laravel 13 (`#[Fillable]`, relasi Eloquent), Factory & Seeder `id_ID` | Migrasi bersih SQLite, seeder data contoh, unit test relasi model |
| **Fase 2: Master Data & Inventaris** | CRUD `categories`, `authors`, `publishers`, `books` (upload cover), `book_copies` (kode inventaris), `members` (`users` 1:1), integrasi sidebar NiceAdmin | Halaman CRUD NiceAdmin lengkap sesuai `rule.MD` |
| **Fase 3: Sirkulasi, Denda & Reservasi** | `BorrowingService`, `FineService`, transaksi pinjam/kembali/perpanjang, kalkulasi denda otomatis `Asia/Makassar`, alur `book_reservations`, command sinkronisasi harian | Sirkulasi end-to-end, Feature Test Pest untuk skenario pinjam, terlambat, denda, dan reservasi |
| **Fase 4: Portal Anggota, Ulasan & Laporan** | Katalog buku interaktif, portal peminjaman/denda/reservasi pribadi anggota, `book_reviews`, laporan & ekspor, finalisasi UI/UX & Laravel Pint | Aplikasi siap produksi + suite test lulus 100% |
