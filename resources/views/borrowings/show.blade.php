<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 170px;">Kode Peminjaman</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold"><code>{{ $borrowing->borrowing_code }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Anggota</th>
            <td>:</td>
            <td class="fw-bold">{{ $borrowing->member?->user?->name ?? '-' }} ({{ $borrowing->member?->member_code ?? '-' }})</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Judul Buku</th>
            <td>:</td>
            <td class="fw-bold">{{ $borrowing->bookCopy?->book?->title ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Kode Eksemplar</th>
            <td>:</td>
            <td class="fw-bold"><code>{{ $borrowing->bookCopy?->inventory_code ?? '-' }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diproses Oleh</th>
            <td>:</td>
            <td class="fw-bold">{{ $borrowing->processor?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tanggal Pinjam</th>
            <td>:</td>
            <td class="fw-bold">{{ $borrowing->borrowed_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Jatuh Tempo</th>
            <td>:</td>
            <td class="fw-bold">{{ $borrowing->due_date?->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tanggal Kembali</th>
            <td>:</td>
            <td class="fw-bold">{{ $borrowing->returned_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status</th>
            <td>:</td>
            <td class="fw-bold">
                <span class="badge {{ $borrowing->status_badge_class }}">{{ $borrowing->status_label }}</span>
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Perpanjangan</th>
            <td>:</td>
            <td class="fw-bold">{{ $borrowing->extended_count }} kali</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Kondisi Pengembalian</th>
            <td>:</td>
            <td class="fw-bold">{{ $borrowing->return_condition_label ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Denda Terkait</th>
            <td>:</td>
            <td class="fw-bold">
                @forelse ($borrowing->fines as $fine)
                    <div>
                        {{ $fine->fine_type_label }}: {{ $fine->formatted_amount }}
                        <span class="badge {{ $fine->status_badge_class }}">{{ $fine->status_label }}</span>
                    </div>
                @empty
                    -
                @endforelse
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Catatan</th>
            <td>:</td>
            <td class="fw-bold">{{ $borrowing->notes ?: '-' }}</td>
        </tr>
    </tbody>
</table>

<div class="mt-3 text-end">
    <a href="{{ route('borrowings.receipt', $borrowing->id) }}" target="_blank" rel="noopener noreferrer"
        class="btn btn-brand btn-sm">
        <i class="fa-solid fa-print"></i>
        <span>Struk</span>
    </a>
</div>
