<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="authorForm" class="form dash-form" action="{{ route('authors.update', $author->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputName" class="form-label">Nama Penulis <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $author->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputName" name="name"
                        maxlength="150" placeholder="Contoh: Andrea Hirata" required
                        data-parsley-required-message="Nama penulis wajib diisi."
                        data-parsley-maxlength="150"
                        data-parsley-maxlength-message="Nama penulis maksimal 150 karakter." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputNationality" class="form-label">Kebangsaan</label>
                    <input value="{{ old('nationality', $author->nationality) }}" type="text"
                        class="form-control @error('nationality') is-invalid @enderror" id="inputNationality"
                        name="nationality" maxlength="80" placeholder="Contoh: Indonesia"
                        data-parsley-maxlength="80"
                        data-parsley-maxlength-message="Kebangsaan maksimal 80 karakter." />
                    @error('nationality')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputBirthYear" class="form-label">Tahun Lahir</label>
                    <input value="{{ old('birth_year', $author->birth_year) }}" type="number"
                        class="form-control @error('birth_year') is-invalid @enderror" id="inputBirthYear"
                        name="birth_year" min="1000" max="{{ date('Y') }}" placeholder="Contoh: 1967"
                        data-parsley-type="integer"
                        data-parsley-min="1000"
                        data-parsley-max="{{ date('Y') }}"
                        data-parsley-type-message="Tahun lahir harus berupa angka."
                        data-parsley-min-message="Tahun lahir minimal 1000."
                        data-parsley-max-message="Tahun lahir maksimal {{ date('Y') }}." />
                    @error('birth_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="inputBio" class="form-label">Biografi</label>
                    <textarea class="form-control @error('bio') is-invalid @enderror" id="inputBio" name="bio"
                        rows="4" placeholder="Masukkan biografi singkat penulis">{{ old('bio', $author->bio) }}</textarea>
                    @error('bio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('authors.index') }}" class="btn btn-cancel">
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
