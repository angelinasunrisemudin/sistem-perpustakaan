<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 150px;">Nama Kategori</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold">{{ $category->name }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Slug</th>
            <td>:</td>
            <td class="fw-bold"><code>{{ $category->slug }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Deskripsi</th>
            <td>:</td>
            <td class="fw-bold">{{ $category->description ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $category->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $category->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
