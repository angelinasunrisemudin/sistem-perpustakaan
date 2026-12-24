<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 150px;">Nama Penerbit</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold">{{ $publisher->name }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Telepon</th>
            <td>:</td>
            <td class="fw-bold">{{ $publisher->phone ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Email</th>
            <td>:</td>
            <td class="fw-bold">{{ $publisher->email ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Website</th>
            <td>:</td>
            <td class="fw-bold">
                @if ($publisher->website)
                    <a href="{{ $publisher->website }}" target="_blank" rel="noopener noreferrer">
                        {{ $publisher->website }}
                    </a>
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Alamat</th>
            <td>:</td>
            <td class="fw-bold">{{ $publisher->address ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $publisher->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $publisher->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
