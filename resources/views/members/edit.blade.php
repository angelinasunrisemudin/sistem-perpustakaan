<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="memberPageForm" class="form dash-form" action="{{ route('members.update', $member->id) }}"
            method="post" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row g-3">
                <!-- Kode Anggota -->
                <div class="col-md-4">
                    <label for="inputMemberCode" class="form-label">Kode Anggota</label>
                    <input value="{{ $member->member_code }}" type="text" class="form-control bg-light"
                        id="inputMemberCode" readonly />
                </div>

                <!-- Nama Lengkap -->
                <div class="col-md-4">
                    <label for="inputNama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $member->user?->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputNama" name="name"
                        placeholder="Masukkan nama lengkap" required
                        data-parsley-required-message="Nama lengkap wajib diisi." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-md-4">
                    <label for="inputEmail" class="form-label">Email <span class="text-danger">*</span></label>
                    <input value="{{ old('email', $member->user?->email) }}" type="email"
                        class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email"
                        placeholder="anggota@perpustakaan.id" required data-parsley-type="email"
                        data-parsley-required-message="Email wajib diisi."
                        data-parsley-type-message="Format email tidak valid." />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kata Sandi -->
                <div class="col-md-6">
                    <label for="inputPassword" class="form-label">Kata Sandi</label>
                    <div class="auth-input-wrap">
                        <input type="password" class="form-control pe-5 @error('password') is-invalid @enderror"
                            id="inputPassword" name="password" placeholder="Kosongkan jika tidak diubah"
                            data-parsley-minlength="6"
                            data-parsley-minlength-message="Kata sandi minimal 6 karakter."
                            data-parsley-errors-container="#passwordError" />
                        <button type="button" class="password-toggle-btn" data-toggle-password="inputPassword"
                            aria-label="Tampilkan atau sembunyikan kata sandi" title="Tampilkan kata sandi">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <div id="passwordError"></div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div class="col-md-6">
                    <label for="inputConfirmPassword" class="form-label">Konfirmasi Kata Sandi</label>
                    <div class="auth-input-wrap">
                        <input type="password"
                            class="form-control pe-5 @error('password_confirmation') is-invalid @enderror"
                            id="inputConfirmPassword" name="password_confirmation" placeholder="Ulangi kata sandi baru"
                            data-parsley-equalto="#inputPassword"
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

                <!-- Nomor Identitas -->
                <div class="col-md-4">
                    <label for="inputIdentityNumber" class="form-label">Nomor Identitas (NIS / NIM / NIK)</label>
                    <input value="{{ old('identity_number', $member->identity_number) }}" type="text"
                        class="form-control @error('identity_number') is-invalid @enderror" id="inputIdentityNumber"
                        name="identity_number" placeholder="Masukkan NIS/NIM/NIK" />
                    @error('identity_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nomor Telepon -->
                <div class="col-md-4">
                    <label for="inputPhone" class="form-label">Nomor Telepon</label>
                    <input value="{{ old('phone', $member->phone) }}" type="text"
                        class="form-control @error('phone') is-invalid @enderror" id="inputPhone" name="phone"
                        placeholder="08xxxxxxxxxx" />
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kuota Pinjam Maksimal -->
                <div class="col-md-4">
                    <label for="inputQuota" class="form-label">Kuota Pinjam Maksimal <span
                            class="text-danger">*</span></label>
                    <input value="{{ old('max_borrow_quota', $member->max_borrow_quota) }}" type="number"
                        min="1" max="255"
                        class="form-control @error('max_borrow_quota') is-invalid @enderror" id="inputQuota"
                        name="max_borrow_quota" required data-parsley-min="1"
                        data-parsley-required-message="Kuota pinjam maksimal wajib diisi."
                        data-parsley-min-message="Kuota pinjam maksimal minimal 1 buku." />
                    @error('max_borrow_quota')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Bergabung -->
                <div class="col-md-4">
                    <label for="inputJoinDate" class="form-label">Tanggal Bergabung <span
                            class="text-danger">*</span></label>
                    <input value="{{ old('join_date', $member->join_date?->format('Y-m-d')) }}" type="date"
                        class="form-control @error('join_date') is-invalid @enderror" id="inputJoinDate"
                        name="join_date" required
                        data-parsley-required-message="Tanggal bergabung wajib diisi." />
                    @error('join_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Kedaluwarsa -->
                <div class="col-md-4">
                    <label for="inputExpiredDate" class="form-label">Tanggal Kedaluwarsa</label>
                    <input value="{{ old('expired_date', $member->expired_date?->format('Y-m-d')) }}" type="date"
                        class="form-control @error('expired_date') is-invalid @enderror" id="inputExpiredDate"
                        name="expired_date" />
                    @error('expired_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status Keanggotaan -->
                <div class="col-md-4">
                    <label for="inputStatus" class="form-label">Status Keanggotaan <span
                            class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="inputStatus"
                        name="status" required data-parsley-required-message="Status keanggotaan wajib dipilih.">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $member->status) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Alamat -->
                <div class="col-md-6">
                    <label for="inputAddress" class="form-label">Alamat</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="inputAddress" name="address"
                        rows="4" placeholder="Masukkan alamat lengkap">{{ old('address', $member->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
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
                        src="{{ $member->user?->avatar ? asset('storage/' . $member->user->avatar) : asset('img/noprofil.png') }}"
                        alt="Preview Avatar" class="rounded w-50 border mt-2" />
                </div>
            </div>

            <!-- Form Actions -->
            <div class="dash-form-actions">
                <a href="{{ route('members.index') }}" class="btn btn-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-brand" id="saveMemberBtn">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>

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
