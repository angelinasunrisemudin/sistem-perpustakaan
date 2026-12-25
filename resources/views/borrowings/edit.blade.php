<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form class="form dash-form" action="{{ route('borrowings.update', $borrowing->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Peminjaman</label>
                    <input type="text" class="form-control" value="{{ $borrowing->borrowing_code }}" readonly />
                </div>

                <div class="col-md-4">
                    <label class="form-label">Anggota</label>
                    <input type="text" class="form-control"
                        value="{{ $borrowing->member?->member_code }} — {{ $borrowing->member?->user?->name }}"
                        readonly />
                </div>

                <div class="col-md-4">
                    <label class="form-label">Eksemplar Buku</label>
                    <input type="text" class="form-control"
                        value="{{ $borrowing->bookCopy?->inventory_code }} — {{ $borrowing->bookCopy?->book?->title }}"
                        readonly />
                </div>

                <div class="col-md-4">
                    <label for="inputDueDate" class="form-label">Tanggal Jatuh Tempo <span
                            class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="inputDueDate"
                        name="due_date" value="{{ old('due_date', $borrowing->due_date?->format('Y-m-d')) }}" required
                        data-parsley-required-message="Tanggal jatuh tempo wajib diisi." />
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes"
                        rows="3" placeholder="Catatan peminjaman">{{ old('notes', $borrowing->notes) }}</textarea>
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
