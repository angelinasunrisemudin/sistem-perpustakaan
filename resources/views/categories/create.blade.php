<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="categoryForm" class="form dash-form" action="{{ route('categories.store') }}" method="post">
            @csrf

            <div class="row g-3">
                <div class="col-md-12">
                    <label for="inputName" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                    <input value="{{ old('name') }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputName" name="name"
                        maxlength="100" placeholder="Contoh: Teknologi Informasi" required
                        data-parsley-required-message="Nama kategori wajib diisi."
                        data-parsley-maxlength="100"
                        data-parsley-maxlength-message="Nama kategori maksimal 100 karakter." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="inputDescription" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="inputDescription"
                        name="description" rows="4" placeholder="Masukkan deskripsi singkat kategori">{{ old('description') }}</textarea>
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
