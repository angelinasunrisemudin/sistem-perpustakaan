<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form class="form dash-form" action="{{ route('reservations.store') }}" method="post">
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
                                {{ $member->member_code }} — {{ $member->user?->name ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    <div id="memberError"></div>
                    @error('member_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputBook" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('book_id') is-invalid @enderror" id="inputBook"
                        name="book_id" required data-parsley-required-message="Judul buku wajib dipilih."
                        data-parsley-errors-container="#bookError">
                        <option value="">-- Pilih Judul Buku --</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                                {{ $book->title }}{{ $book->isbn ? ' (' . $book->isbn . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div id="bookError"></div>
                    @error('book_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes"
                        rows="3" placeholder="Catatan reservasi (opsional)">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('reservations.index') }}" class="btn btn-cancel">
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
