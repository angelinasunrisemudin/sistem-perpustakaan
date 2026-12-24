<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 150px;">Nama Penulis</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold">{{ $author->name }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Kebangsaan</th>
            <td>:</td>
            <td class="fw-bold">{{ $author->nationality ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tahun Lahir</th>
            <td>:</td>
            <td class="fw-bold">{{ $author->birth_year ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Biografi</th>
            <td>:</td>
            <td class="fw-bold">{{ $author->bio ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $author->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $author->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
