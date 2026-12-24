# Aturan Standar Pembuatan CRUD (`laravel-nicedash`)

Dokumen ini menjadi acuan wajib saat membuat modul CRUD baru (Create, Read, Edit, Show, Delete) agar konsisten dengan arsitektur, tampilan, dan standar keamanan yang digunakan pada modul **User** (`UserController`, `resources/views/user/*`, dan `layouts/app.blade.php`).

---

## 1. Struktur File & Penamaan

Untuk modul baru bernama `{Module}` (misal: `Product` / `product`):

| Komponen | Lokasi & Penamaan | Contoh (`User`) |
| :--- | :--- | :--- |
| **Migration** | `database/migrations/YYYY_MM_DD_create_{modules}_table.php` | `0001_01_01_000000_create_users_table.php` |
| **Model** | `app/Models/{Module}.php` (PascalCase, singular) | `app/Models/User.php` |
| **Controller** | `app/Http/Controllers/{Module}Controller.php` (Resource Controller) | `app/Http/Controllers/UserController.php` |
| **Route** | `routes/web.php` → `Route::resource('/{module}', {Module}Controller::class)` | `Route::resource('/user', UserController::class)` |
| **Views** | `resources/views/{module}/` | `resources/views/user/` |
| — Read (List) | `resources/views/{module}/index.blade.php` | `resources/views/user/index.blade.php` |
| — Create | `resources/views/{module}/create.blade.php` | `resources/views/user/create.blade.php` |
| — Edit | `resources/views/{module}/edit.blade.php` | `resources/views/user/edit.blade.php` |
| — Show (Modal) | `resources/views/{module}/show.blade.php` | `resources/views/user/show.blade.php` |
| **Sidebar** | `resources/views/layouts/app.blade.php` (`<ul class="nav-list">`) | Menu `User` |

---

## 2. Model & Migration

- Gunakan attribute Laravel 13 `#[Fillable([...])]` untuk daftar kolom yang boleh diisi mass-assignment (dan `#[Hidden([...])]` untuk field sensitif bila ada).
- Definisikan `casts()` untuk tipe data khusus (tanggal, boolean, integer, hashed, dll.).

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'image'])]
class Product extends Model
{
    //
}
```

---

## 3. Routing & Hak Akses

- Daftarkan route di dalam grup `Route::middleware('auth')` di `routes/web.php`.
- Jika modul khusus role tertentu (misalnya `Superadmin`), bungkus dengan `Route::middleware('role:Superadmin')`.

```php
Route::middleware('role:Superadmin')->group(function () {
    Route::resource('/product', ProductController::class);
});
```

---

## 4. Aturan Controller (`{Module}Controller`)

Gunakan 7 method resource standar (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan **Route Model Binding**.

### Ketentuan Umum
1. **Query List (`index`)**: Gunakan `Model::latest()->get()` dan kirim `'title'` ke view.
2. **Validasi (`store` & `update`)**:
   - Selalu gunakan `$validated = $request->validate([...], [...]);` dengan pesan error **Bahasa Indonesia**.
   - Untuk kolom `unique` saat `update`, gunakan `Rule::unique('table', 'column')->ignore($model->id)`.
   - Hanya kirim `$validated` ke `Model::create($validated)` / `$model->update($validated)` (jangan pernah `$request->all()`).
3. **Upload File / Gambar** (jika ada):
   - Validasi: `['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024']` (sesuaikan bila butuh format/ukuran lain).
   - Simpan ke disk `public` dengan nama acak: `$request->file('image')->store('products', 'public')`.
   - Saat `update`: simpan path file lama (`$oldFile`), lakukan `$model->update($validated)`, lalu hapus `$oldFile` hanya jika update berhasil.
   - Saat `catch (Throwable $e)`: hapus file baru yang terlanjur diunggah agar tidak menjadi file sampah (*orphan file*).
   - Saat `destroy`: simpan path file, hapus record, lalu hapus file dari `Storage::disk('public')`.
4. **Error Handling Aman**:
   - Bungkus operasi simpan/ubah/hapus dengan `try { ... } catch (Throwable $e)`.
   - Catat error ke log server dengan `report($e);`.
   - **Dilarang** menampilkan `$e->getMessage()` ke flash message user — tampilkan pesan generik yang ramah pengguna.
5. **Flash Message**:
   - Gunakan `->with('success', '...')` atau `->with('error', '...')`.
   - Notifikasi SweetAlert2 sudah otomatis ditangani secara global di `resources/views/layouts/app.blade.php`.

### Pola Contoh Controller
```php
public function index()
{
    return view('product.index', [
        'title' => 'Product',
        'products' => Product::latest()->get(),
    ]);
}

public function create()
{
    return view('product.create', [
        'title' => 'Create Product',
    ]);
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
    ], [
        'name.required' => 'Nama wajib diisi.',
        'image.image' => 'Gambar harus berupa file gambar.',
        'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
        'image.max' => 'Ukuran gambar maksimal 1MB.',
    ]);

    try {
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('product.index')->with('success', 'Data berhasil ditambahkan.');
    } catch (Throwable $e) {
        report($e);

        if (is_string($validated['image'] ?? null)) {
            Storage::disk('public')->delete($validated['image']);
        }

        return back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
    }
}

public function show(Product $product)
{
    return view('product.show', [
        'product' => $product,
    ]);
}

public function edit(Product $product)
{
    return view('product.edit', [
        'title' => 'Edit Product',
        'product' => $product,
    ]);
}

public function update(Request $request, Product $product)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
    ], [
        'name.required' => 'Nama wajib diisi.',
    ]);

    try {
        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('product.index')->with('success', 'Data berhasil diperbarui.');
    } catch (Throwable $e) {
        report($e);

        if (is_string($validated['image'] ?? null)) {
            Storage::disk('public')->delete($validated['image']);
        }

        return back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.');
    }
}

public function destroy(Product $product)
{
    try {
        $image = $product->image;

        $product->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('product.index')->with('success', 'Data berhasil dihapus.');
    } catch (Throwable $e) {
        report($e);

        return back()->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
    }
}
```

---

## 5. Aturan View — Read (`index.blade.php`)

- Gunakan komponen layout `<x-app>` dengan `<x-slot:title>{{ $title }}</x-slot>`.
- Gunakan 2 blok `.dash-card`:
  1. Card judul halaman: `<div class="dash-card fw-bold">{{ $title }}</div>`
  2. Card konten utama: tombol **Tambah** (`btn btn-brand mb-2`) + tabel DataTables.
- Gunakan class tabel `table table-bordered dash-table datatable align-middle w-100` di dalam `<div class="table-responsive">` (otomatis diinisialisasi DataTables oleh `public/js/app.js`).
- Kolom pertama adalah `No` (`{{ $loop->iteration }}`), kolom terakhir adalah `Aksi` (`<th class="text-center no-sort">Aksi</th>` dan `<td class="text-center text-nowrap">`).
- Gunakan `<div class="action-group">` dengan 3 tombol standar:
  - **Detail** → memanggil modal global `#detailModal` (di `layouts/app.blade.php`) dengan `data-url`, `data-title`, dan `data-size` (`sm`, `md`, `lg`, `xl`, `fullscreen`).
  - **Ubah** → link ke route `edit` dengan class `btn-action btn-action-edit`.
  - **Hapus** → memanggil modal global `#deleteModal` (di `layouts/app.blade.php`) dengan `data-url` (opsional `data-title` & `data-message`).
- **Jangan menduplikasi** `#detailModal`, `#deleteModal`, maupun script `.btn-action-detail` / `.btn-action-delete` di halaman `index.blade.php`.

```blade
<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('product.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="productsTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Product" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('product.show', $product->id) }}"
                                        data-title="Detail Product" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('product.edit', $product->id) }}"
                                        class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Product">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Product" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('product.destroy', $product->id) }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app>
```

---

## 6. Aturan View — Create (`create.blade.php`) & Edit (`edit.blade.php`)

- Struktur layout sama dengan `index`: `<x-app>`, card judul, lalu card form.
- Tag `<form>` wajib memakai class `form dash-form` (agar Parsley.js otomatis aktif), `@csrf`, dan `@method('PUT')` khusus pada `edit.blade.php`. Tambahkan `enctype="multipart/form-data"` jika ada input file.
- Gunakan grid Bootstrap `<div class="row g-3">`.
- Setiap input wajib menyertakan:
  - Tanda wajib `<span class="text-danger">*</span>` pada label jika `required`.
  - Nilai `old('field')` (Create) atau `old('field', $model->field)` (Edit).
  - Untuk `<select>`, gunakan `@selected(old('field', $model->field ?? '') == 'value')` dan tambahkan class `select2-default` jika membutuhkan dropdown pencarian.
  - Class `@error('field') is-invalid @enderror` dan blok `@error('field') <div class="invalid-feedback">{{ $message }}</div> @enderror` (gunakan `d-block` jika berada di luar input group).
  - Atribut Parsley.js berbahasa Indonesia (misal: `required data-parsley-required-message="..."`).
- **Upload gambar dengan preview**: gunakan `id="upload"` pada `<input type="file" accept="image/*">` dan `id="preview"` pada `<img>` (sudah otomatis terhubung di `layouts/app.blade.php`; untuk gambar kedua tersedia `id="upload-2"` & `id="preview-2"`).
- **Tombol aksi form** diletakkan di `<div class="dash-form-actions">`:
  - Batal: `<a href="{{ route('{module}.index') }}" class="btn btn-cancel"><i class="fa-solid fa-xmark"></i><span>Batal</span></a>`
  - Simpan: `<button type="submit" class="btn btn-brand"><i class="fa-solid fa-floppy-disk"></i><span>Simpan</span></button>`

---

## 7. Aturan View — Show (`show.blade.php`)

- File `show.blade.php` adalah **partial HTML** (tanpa `<x-app>`), karena kontennya dimuat via AJAX ke dalam `#detailContent` pada `#detailModal`.
- Gunakan tabel detail yang ringkas dan konsisten:
  - `<table class="table table-sm table-borderless mb-0 small">`
  - Kolom label `class="text-muted fw-medium"` dengan lebar tetap (misal `style="width: 150px;"`), pemisah `:`, dan nilai `class="fw-bold"`.
  - Jika ada gambar, gunakan grid `col-md-3` (gambar) dan `col-md-9` (tabel detail), seperti pada `resources/views/user/show.blade.php`.
- Format tanggal menggunakan `translatedFormat('d F Y, H:i') ?? '-'`.

```blade
<div class="row">
    <div class="col-md-3">
        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('img/noprofil.png') }}"
            alt="Gambar {{ $product->name }}" class="rounded w-100" />
    </div>
    <div class="col-md-9">
        <table class="table table-sm table-borderless mb-0 small">
            <tbody>
                <tr>
                    <th class="text-muted fw-medium" style="width: 150px;">Nama</th>
                    <td style="width: 10px;">:</td>
                    <td class="fw-bold">{{ $product->name }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Dibuat Pada</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $product->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Diperbarui Pada</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $product->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
```

---

## 8. Menambahkan Menu ke Sidebar

Tambahkan item navigasi di `resources/views/layouts/app.blade.php` di dalam `<ul class="nav-list">`:

```blade
<li>
    <a href="{{ route('product.index') }}"
        class="nav-link-item {{ request()->routeIs('product.*') ? 'active' : '' }}"
        data-nav="Product">
        <i class="fa-solid fa-box"></i>
        <span>Product</span>
    </a>
</li>
```

Jika menu hanya untuk role tertentu, bungkus dengan `@if (auth()->user()?->role === 'Superadmin') ... @endif` dan pastikan route-nya juga memakai middleware `role:Superadmin`.

---

## 9. Standar Keamanan Wajib pada Setiap CRUD

1. **Akses & Otorisasi**: Proteksi semua route dengan `auth` dan tambahkan `role:...` sesuai hak akses modul.
2. **Validasi & Mass Assignment**: Selalu pakai `$validated` dan atribut `#[Fillable([...])]` pada Model.
3. **Anti-XSS**: Selalu gunakan `{{ ... }}` di Blade (hindari `{!! ... !!}`), dan gunakan `@json(...)` jika mengirim data PHP ke JavaScript.
4. **Anti-CSRF**: Semua form `POST`, `PUT`, `DELETE` wajib memiliki `@csrf`.
5. **Anti-SQL Injection**: Gunakan Eloquent ORM / Query Builder berparameter, hindari raw SQL dengan input user.
6. **Error Handling**: Gunakan `report($e)` dan jangan tampilkan `$e->getMessage()` ke pengguna.

---

## 10. Checklist Cepat Sebelum Modul CRUD Selesai

- [ ] Migration dibuat dan dijalankan (`php artisan migrate`).
- [ ] Model memiliki `#[Fillable([...])]` dan relasi/casts yang diperlukan.
- [ ] Route `Route::resource` terdaftar dengan middleware `auth` (+ `role:...` jika perlu).
- [ ] Controller lengkap (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan validasi Bahasa Indonesia & `report($e)`.
- [ ] View `index`, `create`, `edit`, `show` mengikuti struktur `.dash-card`, `.datatable`, `.form`, dan memakai modal global `#detailModal` & `#deleteModal`.
- [ ] Menu sidebar ditambahkan di `layouts/app.blade.php`.
- [ ] Verifikasi kompilasi Blade (`php artisan view:cache && php artisan view:clear`) dan cek sintaks PHP (`php -l`).
