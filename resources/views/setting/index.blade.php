<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="settingForm" class="form dash-form" action="{{ route('setting.update') }}" method="post"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row g-3">
                <!-- App Name -->
                <div class="col-md-6">
                    <label for="inputAppName" class="form-label">Nama Aplikasi <span class="text-danger">*</span></label>
                    <input value="{{ old('app_name', $setting->app_name ?? '') }}" type="text"
                        class="form-control @error('app_name') is-invalid @enderror" id="inputAppName" name="app_name"
                        placeholder="Masukkan nama aplikasi" required
                        data-parsley-required-message="Nama aplikasi wajib diisi." />
                    @error('app_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Copyright -->
                <div class="col-md-6">
                    <label for="inputCopyright" class="form-label">Copyright <span class="text-danger">*</span></label>
                    <input value="{{ old('copyright', $setting->copyright ?? '') }}" type="text"
                        class="form-control @error('copyright') is-invalid @enderror" id="inputCopyright"
                        name="copyright" placeholder="© 2026 NiceDash. All rights reserved." required
                        data-parsley-required-message="Copyright wajib diisi." />
                    @error('copyright')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Keywords -->
                <div class="col-md-12">
                    <label for="inputKeywords" class="form-label">Keywords</label>
                    <input value="{{ old('keywords', $setting->keywords ?? '') }}" type="text"
                        class="form-control @error('keywords') is-invalid @enderror" id="inputKeywords" name="keywords"
                        placeholder="Pisahkan dengan koma, misal: dashboard, analytics, admin" />
                    @error('keywords')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="col-md-12">
                    <label for="inputDescription" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="inputDescription" name="description"
                        rows="3" placeholder="Masukkan deskripsi aplikasi">{{ old('description', $setting->description ?? '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Logo -->
                <div class="col-md-6">
                    <label for="upload" class="form-label">Logo</label>
                    <input type="file" class="form-control @error('logo') is-invalid @enderror" id="upload"
                        name="logo" accept="image/*" />
                    <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 1MB.</div>
                    @error('logo')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <img id="preview"
                        src="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('img/logo.png') }}"
                        alt="Preview Logo" class="rounded border mt-2 p-2" style="max-height: 120px;" />
                </div>
            </div>

            <!-- Form Actions -->
            <div class="dash-form-actions">
                <button type="submit" class="btn btn-brand" id="saveSettingBtn">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>

    @push('modals')
    @endpush

    @push('scripts')
    @endpush
</x-app>
