<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="categoryForm" class="form dash-form" action="{{ route('categories.update', $category->id) }}"
            method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputName" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $category->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputName" name="name"
                        maxlength="100" placeholder="Contoh: Teknologi Informasi" required
                        data-parsley-required-message="Nama kategori wajib diisi."
                        data-parsley-maxlength="100"
                        data-parsley-maxlength-message="Nama kategori maksimal 100 karakter." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputSlug" class="form-label">Slug</label>
                    <input value="{{ $category->slug }}" type="text" class="form-control" id="inputSlug" readonly
                        disabled />
                    <div class="form-text">Slug diperbarui otomatis dari nama kategori.</div>
                </div>

                <div class="col-md-12">
                    <label for="inputDescription" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="inputDescription"
                        name="description" rows="4" placeholder="Masukkan deskripsi singkat kategori">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('categories.index') }}" class="btn btn-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-brand">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</x-app>
