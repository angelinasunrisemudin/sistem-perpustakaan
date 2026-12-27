<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('fines.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="finesTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pinjam</th>
                        <th>Anggota</th>
                        <th>Jenis</th>
                        <th>Keterlambatan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($fines as $fine)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $fine->borrowing?->borrowing_code ?? '-' }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $fine->member?->user?->name ?? '-' }}</div>
                                <div class="text-muted small">{{ $fine->member?->member_code ?? '-' }}</div>
                            </td>
                            <td>{{ $fine->fine_type_label }}</td>
                            <td>{{ $fine->late_days > 0 ? $fine->late_days . ' hari' : '-' }}</td>
                            <td class="fw-semibold">{{ $fine->formatted_amount }}</td>
                            <td>
                                <span class="badge {{ $fine->status_badge_class }}">
                                    {{ $fine->status_label }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Denda" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('fines.show', $fine->id) }}" data-title="Detail Denda"
                                        data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('fines.receipt', $fine->id) }}" target="_blank"
                                        rel="noopener noreferrer" class="btn-action btn-action-detail" title="Struk"
                                        aria-label="Cetak Struk Denda">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                    @if ($fine->status === 'unpaid')
                                        <form action="{{ route('fines.pay', $fine->id) }}" method="post"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-action btn-action-edit"
                                                title="Bayar Lunas" aria-label="Bayar Lunas">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn-action btn-action-delete btn-waive-fine"
                                            title="Bebaskan Denda" aria-label="Bebaskan Denda" data-bs-toggle="modal"
                                            data-bs-target="#waiveFineModal"
                                            data-url="{{ route('fines.waive', $fine->id) }}"
                                            data-amount="{{ $fine->formatted_amount }}">
                                            <i class="fa-solid fa-ban"></i>
                                        </button>
                                        <a href="{{ route('fines.edit', $fine->id) }}"
                                            class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Denda">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endif
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Denda" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('fines.destroy', $fine->id) }}">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('modals')
        <div class="modal fade custom-modal" id="waiveFineModal" tabindex="-1" aria-labelledby="waiveFineModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="waiveFineModalLabel">Pembebasan Denda</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form id="waiveFineForm" method="post">
                        @csrf
                        <div class="modal-body">
                            <p class="small text-muted mb-3">
                                Nominal denda: <strong id="waiveFineAmount">-</strong>
                            </p>
                            <div class="mb-0">
                                <label for="waiveNotes" class="form-label">Alasan Pembebasan <span
                                        class="text-danger">*</span></label>
                                <textarea name="notes" id="waiveNotes" class="form-control" rows="3" required
                                    placeholder="Masukkan alasan pembebasan denda"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light border rounded-3 px-3"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-brand">
                                <i class="fa-solid fa-check"></i>
                                <span>Bebaskan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endpush

    @push('scripts')
        <script>
            $(document).on('click', '.btn-waive-fine', function() {
                $('#waiveFineForm').attr('action', $(this).data('url'));
                $('#waiveFineAmount').text($(this).data('amount'));
                $('#waiveNotes').val('');
            });
        </script>
    @endpush
</x-app>
