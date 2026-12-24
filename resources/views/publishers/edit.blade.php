<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="publisherForm" class="form dash-form" action="{{ route('publishers.update', $publisher->id) }}"
            method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputName" class="form-label">Nama Penerbit <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $publisher->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputName" name="name"
                        maxlength="150" placeholder="Contoh: Gramedia Pustaka Utama" required
                        data-parsley-required-message="Nama penerbit wajib diisi."
                        data-parsley-maxlength="150"
                        data-parsley-maxlength-message="Nama penerbit maksimal 150 karakter." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputPhone" class="form-label">Telepon</label>
                    <input value="{{ old('phone', $publisher->phone) }}" type="text"
                        class="form-control @error('phone') is-invalid @enderror" id="inputPhone" name="phone"
                        maxlength="30" placeholder="Contoh: (021) 53650110"
                        data-parsley-maxlength="30"
                        data-parsley-maxlength-message="Nomor telepon maksimal 30 karakter." />
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputEmail" class="form-label">Email</label>
                    <input value="{{ old('email', $publisher->email) }}" type="email"
                        class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email"
                        maxlength="120" placeholder="Contoh: redaksi@gramedia.com" data-parsley-type="email"
                        data-parsley-type-message="Format email tidak valid."
                        data-parsley-maxlength="120"
                        data-parsley-maxlength-message="Email maksimal 120 karakter." />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputWebsite" class="form-label">Website</label>
                    <input value="{{ old('website', $publisher->website) }}" type="url"
                        class="form-control @error('website') is-invalid @enderror" id="inputWebsite" name="website"
                        maxlength="255" placeholder="Contoh: https://www.gramedia.com" data-parsley-type="url"
                        data-parsley-type-message="Format URL website tidak valid (gunakan http:// atau https://)."
                        data-parsley-maxlength="255"
                        data-parsley-maxlength-message="Website maksimal 255 karakter." />
                    @error('website')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="inputAddress" class="form-label">Alamat</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="inputAddress" name="address"
                        rows="3" placeholder="Masukkan alamat lengkap penerbit">{{ old('address', $publisher->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('publishers.index') }}" class="btn btn-cancel">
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
