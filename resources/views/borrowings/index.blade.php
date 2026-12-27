<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('borrowings.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="borrowingsTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pinjam</th>
                        <th>Anggota</th>
                        <th>Buku &amp; Eksemplar</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($borrowings as $borrowing)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $borrowing->borrowing_code }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $borrowing->member?->user?->name ?? '-' }}</div>
                                <div class="text-muted small">{{ $borrowing->member?->member_code ?? '-' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $borrowing->bookCopy?->book?->title ?? '-' }}</div>
                                <div class="text-muted small"><code>{{ $borrowing->bookCopy?->inventory_code ?? '-' }}</code></div>
                            </td>
                            <td>{{ $borrowing->borrowed_at?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                            <td>{{ $borrowing->due_date?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $borrowing->status_badge_class }}">
                                    {{ $borrowing->status_label }}
                                </span>
                                @if ($borrowing->extended_count > 0)
                                    <span class="badge bg-info-subtle text-info border border-info-subtle">Diperpanjang</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Peminjaman" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('borrowings.show', $borrowing->id) }}"
                                        data-title="Detail Peminjaman" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('borrowings.receipt', $borrowing->id) }}" target="_blank"
                                        rel="noopener noreferrer" class="btn-action btn-action-detail" title="Struk"
                                        aria-label="Cetak Struk Peminjaman">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                    @if ($borrowing->isActive())
                                        <button type="button" class="btn-action btn-action-edit btn-return-borrowing"
                                            title="Kembalikan Buku" aria-label="Kembalikan Buku"
                                            data-bs-toggle="modal" data-bs-target="#returnBorrowingModal"
                                            data-url="{{ route('borrowings.return', $borrowing->id) }}"
                                            data-code="{{ $borrowing->borrowing_code }}">
                                            <i class="fa-solid fa-rotate-left"></i>
                                        </button>
                                    @endif
                                    @if ($borrowing->status === 'borrowed' && $borrowing->extended_count < 1)
                                        <form action="{{ route('borrowings.extend', $borrowing->id) }}" method="post"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-action btn-action-detail"
                                                title="Perpanjang 7 Hari" aria-label="Perpanjang Peminjaman">
                                                <i class="fa-solid fa-calendar-plus"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('borrowings.edit', $borrowing->id) }}"
                                        class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Peminjaman">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    @if (! $borrowing->isActive())
                                        <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                            aria-label="Hapus Peminjaman" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-url="{{ route('borrowings.destroy', $borrowing->id) }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('modals')
        <div class="modal fade custom-modal" id="returnBorrowingModal" tabindex="-1"
            aria-labelledby="returnBorrowingModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="returnBorrowingModalLabel">Proses Pengembalian Buku</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form id="returnBorrowingForm" method="post">
                        @csrf
                        <div class="modal-body">
                            <p class="small text-muted mb-3">
                                Transaksi: <strong id="returnBorrowingCode">-</strong>
                            </p>
                            <div class="mb-3">
                                <label for="returnCondition" class="form-label">Kondisi Buku Saat Kembali <span
                                        class="text-danger">*</span></label>
                                <select name="return_condition" id="returnCondition" class="form-select" required>
                                    @foreach (\App\Models\Borrowing::RETURN_CONDITIONS as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 d-none" id="conditionFineWrapper">
                                <label for="conditionFineAmount" class="form-label">Nominal Denda Kerusakan/Hilang (Rp)</label>
                                <input type="number" name="condition_fine_amount" id="conditionFineAmount"
                                    class="form-control" min="0" placeholder="Kosongkan untuk tarif default" />
                            </div>
                            <div class="mb-0">
                                <label for="returnNotes" class="form-label">Catatan Pengembalian</label>
                                <textarea name="notes" id="returnNotes" class="form-control" rows="2"
                                    placeholder="Catatan tambahan (opsional)"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light border rounded-3 px-3"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-brand">
                                <i class="fa-solid fa-check"></i>
                                <span>Proses Pengembalian</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endpush

    @push('scripts')
        <script>
            $(document).on('click', '.btn-return-borrowing', function() {
                $('#returnBorrowingForm').attr('action', $(this).data('url'));
                $('#returnBorrowingCode').text($(this).data('code'));
                $('#returnCondition').val('good').trigger('change');
            });

            $('#returnCondition').on('change', function() {
                const val = $(this).val();
                if (val === 'damaged' || val === 'lost') {
                    $('#conditionFineWrapper').removeClass('d-none');
                } else {
                    $('#conditionFineWrapper').addClass('d-none');
                    $('#conditionFineAmount').val('');
                }
            });
        </script>
    @endpush
</x-app>
