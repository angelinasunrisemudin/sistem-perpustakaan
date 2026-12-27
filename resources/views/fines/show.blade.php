<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 170px;">Kode Peminjaman</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold"><code>{{ $fine->borrowing?->borrowing_code ?? '-' }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Anggota</th>
            <td>:</td>
            <td class="fw-bold">{{ $fine->member?->user?->name ?? '-' }} ({{ $fine->member?->member_code ?? '-' }})</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Judul Buku</th>
            <td>:</td>
            <td class="fw-bold">{{ $fine->borrowing?->bookCopy?->book?->title ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Jenis Denda</th>
            <td>:</td>
            <td class="fw-bold">{{ $fine->fine_type_label }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Hari Terlambat</th>
            <td>:</td>
            <td class="fw-bold">{{ $fine->late_days }} hari</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tarif Harian</th>
            <td>:</td>
            <td class="fw-bold">Rp {{ number_format($fine->daily_rate, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Total Nominal</th>
            <td>:</td>
            <td class="fw-bold text-danger">{{ $fine->formatted_amount }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status</th>
            <td>:</td>
            <td class="fw-bold">
                <span class="badge {{ $fine->status_badge_class }}">{{ $fine->status_label }}</span>
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diproses Oleh</th>
            <td>:</td>
            <td class="fw-bold">{{ $fine->paidBy?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tanggal Diproses</th>
            <td>:</td>
            <td class="fw-bold">{{ $fine->paid_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Catatan</th>
            <td>:</td>
            <td class="fw-bold">{{ $fine->notes ?: '-' }}</td>
        </tr>
    </tbody>
</table>

<div class="mt-3 text-end">
    <a href="{{ route('fines.receipt', $fine->id) }}" target="_blank" rel="noopener noreferrer"
        class="btn btn-brand btn-sm">
        <i class="fa-solid fa-print"></i>
        <span>Struk</span>
    </a>
</div>
