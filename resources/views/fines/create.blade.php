<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form class="form dash-form" action="{{ route('fines.store') }}" method="post">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputBorrowing" class="form-label">Transaksi Peminjaman <span
                            class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('borrowing_id') is-invalid @enderror"
                        id="inputBorrowing" name="borrowing_id" required
                        data-parsley-required-message="Transaksi peminjaman wajib dipilih."
                        data-parsley-errors-container="#borrowingError">
                        <option value="">-- Pilih Transaksi Peminjaman --</option>
                        @foreach ($borrowings as $borrowing)
                            <option value="{{ $borrowing->id }}" @selected(old('borrowing_id') == $borrowing->id)>
                                {{ $borrowing->borrowing_code }} — {{ $borrowing->member?->user?->name ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    <div id="borrowingError"></div>
                    @error('borrowing_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputFineType" class="form-label">Jenis Denda <span class="text-danger">*</span></label>
                    <select class="form-select @error('fine_type') is-invalid @enderror" id="inputFineType"
                        name="fine_type" required data-parsley-required-message="Jenis denda wajib dipilih.">
                        @foreach (\App\Models\Fine::TYPES as $value => $label)
                            <option value="{{ $value }}" @selected(old('fine_type', 'late') == $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('fine_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputAmount" class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('amount') is-invalid @enderror" id="inputAmount"
                        name="amount" value="{{ old('amount', 1000) }}" min="1000" required
                        data-parsley-required-message="Nominal denda wajib diisi." />
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes"
                        rows="3" placeholder="Keterangan denda">{{ old('notes') }}</textarea>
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
