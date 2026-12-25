# Sistem Informasi Perpustakaan Sekolah

Aplikasi web **Sistem Informasi Perpustakaan Sekolah** berbasis **Laravel 13** dan template **NiceDash (Bootstrap 5.3)** untuk mengelola katalog buku, eksemplar, keanggotaan, peminjaman, pengembalian, denda keterlambatan, reservasi online, ulasan buku, serta laporan perpustakaan.

Proyek ini dibuat sebagai Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web 2 (Laravel 13).

---

## Fitur Utama

### 1. Administrator / Pustakawan (`Admin`)
- **Dashboard & Statistik**: Ringkasan data koleksi, anggota, peminjaman aktif, denda, dan grafik visualisasi.
- **Master Data Katalog**: Manajemen Kategori (`categories`), Penulis (`authors`), dan Penerbit (`publishers`).
- **Koleksi Buku**: Manajemen Data Buku (`books`) dan Eksemplar Buku (`book_copies`).
- **Keanggotaan**: Pendaftaran dan pengelolaan data anggota perpustakaan (`members`).
- **Sirkulasi & Transaksi**: Peminjaman & pengembalian buku (`borrowings`), perpanjangan waktu pinjam, serta perhitungan denda otomatis (`fines`).
- **Reservasi & Moderasi**: Pengelolaan reservasi buku online (`book_reservations`) dan moderasi ulasan buku (`book_reviews`).
- **Laporan**: Laporan koleksi, sirkulasi peminjaman, denda, inventaris, dan buku populer.
- **Pengaturan & User**: Manajemen pengguna serta pengaturan dinamis aplikasi (nama aplikasi, copyright, keywords, deskripsi, dan logo).

### 2. Anggota / Siswa (`Member`)
- **Katalog Buku**: Melihat dan mencari koleksi buku perpustakaan beserta detailnya.
- **Reservasi Buku Online**: Melakukan reservasi buku yang tersedia atau sedang dipinjam.
- **Riwayat Peminjaman & Denda**: Memantau status peminjaman dan denda pribadi.
- **Ulasan Buku**: Memberikan ulasan dan rating pada buku yang tersedia.

---

## Struktur Database (10 Tabel Baru)

Selain tabel bawaan `users` dan `settings`, sistem ini memiliki 10 tabel utama:
1. `categories` — Kategori buku
2. `authors` — Data penulis buku
3. `publishers` — Data penerbit buku
4. `books` — Katalog informasi buku
5. `book_copies` — Manajemen eksemplar / stok fisik buku
6. `members` — Data anggota perpustakaan
7. `borrowings` — Transaksi peminjaman dan pengembalian
8. `fines` — Catatan dan perhitungan denda keterlambatan
9. `book_reservations` — Reservasi buku online
10. `book_reviews` — Ulasan dan rating buku dari anggota

---

## Teknologi & Konfigurasi

| Kategori | Teknologi / Konfigurasi |
| :--- | :--- |
| **Backend** | PHP `>= 8.3`, Laravel `13` |
| **Frontend UI** | Template NiceDash (Bootstrap `5.3.3`, Font Awesome, Chart.js, DataTables, SweetAlert2) |
| **Database** | SQLite (default) |
| **Lokalisasi** | Bahasa Indonesia (`id`), Timezone `Asia/Makassar` |
| **Dokumentasi** | `PRD.md` (termasuk ERD Mermaid), `rule.MD`, `task_1` – `task_6` |

---

## Instalasi & Menjalankan Aplikasi

1. **Clone repository & masuk ke folder proyek**
   ```bash
   git clone <url-repository-github-kamu>
   cd sistem-perpustakaan