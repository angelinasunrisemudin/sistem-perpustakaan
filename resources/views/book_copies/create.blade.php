<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="bookCopyForm" class="form dash-form" action="{{ route('book-copies.store') }}" method="post">
            @csrf

            <div class="row g-3">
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

                <div class="col-md-3">
                    <label for="inputQuantity" class="form-label">Jumlah Eksemplar</label>
                    <input value="{{ old('quantity', 1) }}" type="number"
                        class="form-control @error('quantity') is-invalid @enderror" id="inputQuantity" name="quantity"
                        min="1" max="100" data-parsley-type="digits"
                        data-parsley-type-message="Jumlah eksemplar harus berupa angka." />
                    <div class="form-text">Isi &gt; 1 untuk generate kode otomatis secara batch.</div>
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputInventoryCode" class="form-label">
                        Kode Inventaris <span class="text-danger" id="inventoryRequiredMark">*</span>
                    </label>
                    <input value="{{ old('inventory_code', $suggestedCode) }}" type="text"
                        class="form-control @error('inventory_code') is-invalid @enderror" id="inputInventoryCode"
                        name="inventory_code" maxlength="50" placeholder="Contoh: {{ $suggestedCode }}" required
                        data-parsley-required-message="Kode inventaris wajib diisi untuk input satuan." />
                    <div class="form-text" id="inventoryCodeHelp">Otomatis berurutan saat jumlah &gt; 1.</div>
                    @error('inventory_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputCondition" class="form-label">Kondisi <span class="text-danger">*</span></label>
                    <select class="form-select @error('condition') is-invalid @enderror" id="inputCondition"
                        name="condition" required data-parsley-required-message="Kondisi buku wajib dipilih.">
                        @foreach (\App\Models\BookCopy::CONDITIONS as $value => $label)
                            <option value="{{ $value }}" @selected(old('condition', 'good') == $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('condition')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputStatus" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="inputStatus" name="status"
                        required data-parsley-required-message="Status eksemplar wajib dipilih.">
                        @foreach (\App\Models\BookCopy::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', 'available') == $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputAcquiredDate" class="form-label">Tanggal Perolehan</label>
                    <input value="{{ old('acquired_date', date('Y-m-d')) }}" type="date"
                        class="form-control @error('acquired_date') is-invalid @enderror" id="inputAcquiredDate"
                        name="acquired_date" />
                    @error('acquired_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes"
                        rows="3" placeholder="Catatan kondisi atau sumber perolehan buku">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('book-copies.index') }}" class="btn btn-cancel">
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

    @push('scripts')
        <script>
            $(function() {
                function toggleBatchMode() {
                    const qty = parseInt($('#inputQuantity').val() || '1', 10);
                    const $code = $('#inputInventoryCode');
                    const $mark = $('#inventoryRequiredMark');

                    if (qty > 1) {
                        $code.prop('required', false).prop('readonly', true);
                        $mark.addClass('d-none');
                    } else {
                        $code.prop('required', true).prop('readonly', false);
                        $mark.removeClass('d-none');
                    }
                }

                $('#inputQuantity').on('input change', toggleBatchMode);
                toggleBatchMode();
            });
        </script>
    @endpush
</x-app>
