<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="userPageForm" class="form dash-form" action="{{ route('dashboard.update') }}" method="post"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row g-3">
                <!-- Nama Lengkap -->
                <div class="col-md-6">
                    <label for="inputNama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $user->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputNama" name="name"
                        placeholder="Masukkan nama lengkap" required
                        data-parsley-required-message="Nama lengkap wajib diisi." />

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <label for="inputEmail" class="form-label">Email <span class="text-danger">*</span></label>
                    <input value="{{ old('email', $user->email) }}" type="email"
                        class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email"
                        placeholder="nama@nicedash.io" required data-parsley-type="email"
                        data-parsley-required-message="Email wajib diisi."
                        data-parsley-type-message="Format email tidak valid." />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kata Sandi Saat Ini -->
                <div class="col-md-4">
                    <label for="inputCurrentPassword" class="form-label">
                        Kata Sandi Saat Ini
                    </label>
                    <div class="auth-input-wrap">
                        <input type="password"
                            class="form-control pe-5 @error('current_password') is-invalid @enderror"
                            id="inputCurrentPassword" name="current_password"
                            placeholder="Wajib jika ubah email/sandi" autocomplete="current-password"
                            data-parsley-errors-container="#currentPasswordError" />
                        <button type="button" class="password-toggle-btn"
                            data-toggle-password="inputCurrentPassword"
                            aria-label="Tampilkan atau sembunyikan kata sandi saat ini"
                            title="Tampilkan kata sandi">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <div class="form-text">Wajib diisi jika mengubah email atau kata sandi.</div>
                    <div id="currentPasswordError"></div>
                    @error('current_password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kata Sandi Baru -->
                <div class="col-md-4">
                    <label for="inputPassword" class="form-label">
                        Kata Sandi Baru
                    </label>
                    <div class="auth-input-wrap">
                        <input type="password" class="form-control pe-5 @error('password') is-invalid @enderror"
                            id="inputPassword" name="password" placeholder="Kosongkan jika tidak diubah"
                            autocomplete="new-password" data-parsley-minlength="8"
                            data-parsley-minlength-message="Kata sandi baru minimal 8 karakter."
                            data-parsley-errors-container="#passwordError" />
                        <button type="button" class="password-toggle-btn" data-toggle-password="inputPassword"
                            aria-label="Tampilkan atau sembunyikan kata sandi" title="Tampilkan kata sandi">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <div class="form-text">Minimal 8 karakter, kombinasi huruf dan angka.</div>
                    <div id="passwordError"></div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div class="col-md-4">
                    <label for="inputConfirmPassword" class="form-label">
                        Konfirmasi Kata Sandi
                    </label>
                    <div class="auth-input-wrap">
                        <input type="password"
                            class="form-control pe-5 @error('password_confirmation') is-invalid @enderror"
                            id="inputConfirmPassword" name="password_confirmation" placeholder="Ulangi kata sandi baru"
                            autocomplete="new-password" data-parsley-equalto="#inputPassword"
                            data-parsley-equalto-message="Konfirmasi kata sandi tidak cocok."
                            data-parsley-errors-container="#confirmPasswordError" />
                        <button type="button" class="password-toggle-btn" data-toggle-password="inputConfirmPassword"
                            aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" title="Tampilkan kata sandi">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <div id="confirmPasswordError"></div>
                    @error('password_confirmation')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Avatar -->
                <div class="col-md-6">
                    <label for="upload" class="form-label">Avatar</label>
                    <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="upload"
                        name="avatar" accept="image/*" />
                    <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 1MB.</div>
                    @error('avatar')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <img id="preview"
                        src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('img/noprofil.png') }}"
                        alt="Preview Avatar" class="rounded w-50  border mt-2" />

                </div>

            </div>

            <!-- Form Actions -->
            <div class="dash-form-actions">
                <a href="{{ route('dashboard.show') }}" class="btn btn-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-brand" id="saveUserBtn">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>

    @push('modals')
    @endpush

    @push('scripts')
        <script>
            $(function() {
                $('.password-toggle-btn').on('mousedown', function(e) {
                    e.preventDefault();
                });

                $('.password-toggle-btn').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const targetId = $(this).data('toggle-password');
                    const input = $('#' + targetId);
                    const icon = $(this).find('i');

                    if (input.attr('type') === 'password') {
                        input.attr('type', 'text');
                        icon.removeClass('fa-eye').addClass('fa-eye-slash');
                        $(this).attr('title', 'Sembunyikan kata sandi');
                    } else {
                        input.attr('type', 'password');
                        icon.removeClass('fa-eye-slash').addClass('fa-eye');
                        $(this).attr('title', 'Tampilkan kata sandi');
                    }
                });
            });
        </script>
    @endpush
</x-app>
