<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 160px;">Kode Inventaris</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold"><code>{{ $bookCopy->inventory_code }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Judul Buku</th>
            <td>:</td>
            <td class="fw-bold">{{ $bookCopy->book?->title ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">ISBN</th>
            <td>:</td>
            <td class="fw-bold">{{ $bookCopy->book?->isbn ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Kondisi</th>
            <td>:</td>
            <td class="fw-bold">
                <span class="badge {{ $bookCopy->condition_badge_class }}">
                    {{ $bookCopy->condition_label }}
                </span>
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status</th>
            <td>:</td>
            <td class="fw-bold">
                <span class="badge {{ $bookCopy->status_badge_class }}">
                    {{ $bookCopy->status_label }}
                </span>
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tanggal Perolehan</th>
            <td>:</td>
            <td class="fw-bold">{{ $bookCopy->acquired_date?->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Catatan</th>
            <td>:</td>
            <td class="fw-bold">{{ $bookCopy->notes ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $bookCopy->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $bookCopy->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
