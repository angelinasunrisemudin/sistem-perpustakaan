<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form class="form dash-form" action="{{ route('fines.update', $fine->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Peminjaman</label>
                    <input type="text" class="form-control" value="{{ $fine->borrowing?->borrowing_code ?? '-' }}"
                        readonly />
                </div>

                <div class="col-md-4">
                    <label class="form-label">Anggota</label>
                    <input type="text" class="form-control"
                        value="{{ $fine->member?->member_code }} — {{ $fine->member?->user?->name }}" readonly />
                </div>

                <div class="col-md-4">
                    <label for="inputAmount" class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('amount') is-invalid @enderror" id="inputAmount"
                        name="amount" value="{{ old('amount', $fine->amount) }}" min="1000" required
                        data-parsley-required-message="Nominal denda wajib diisi." />
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes"
                        rows="3" placeholder="Keterangan denda">{{ old('notes', $fine->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('fines.index') }}" class="btn btn-cancel">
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
