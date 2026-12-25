<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form class="form dash-form" action="{{ route('borrowings.store') }}" method="post">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputMember" class="form-label">Anggota <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('member_id') is-invalid @enderror" id="inputMember"
                        name="member_id" required data-parsley-required-message="Anggota wajib dipilih."
                        data-parsley-errors-container="#memberError">
                        <option value="">-- Pilih Anggota Aktif --</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                                {{ $member->member_code }} — {{ $member->user?->name ?? '-' }} (Kuota: {{ $member->max_borrow_quota }})
                            </option>
                        @endforeach
                    </select>
                    <div id="memberError"></div>
                    @error('member_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputBookCopy" class="form-label">Eksemplar Buku <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('book_copy_id') is-invalid @enderror"
                        id="inputBookCopy" name="book_copy_id" required
                        data-parsley-required-message="Eksemplar buku wajib dipilih."
                        data-parsley-errors-container="#bookCopyError">
                        <option value="">-- Pilih Eksemplar Tersedia --</option>
                        @foreach ($bookCopies as $copy)
                            <option value="{{ $copy->id }}" @selected(old('book_copy_id') == $copy->id)>
                                {{ $copy->inventory_code }} — {{ $copy->book?->title ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    <div id="bookCopyError"></div>
                    @error('book_copy_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes"
                        rows="3" placeholder="Catatan peminjaman (opsional)">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('borrowings.index') }}" class="btn btn-cancel">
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
