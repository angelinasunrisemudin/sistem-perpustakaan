<div class="row g-3">
    <div class="col-md-3">
        <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('img/noimage-potrait.jpg') }}"
            alt="Sampul {{ $book->title }}" class="rounded border w-100" />
    </div>
    <div class="col-md-9">
        <table class="table table-sm table-borderless mb-0 small">
            <tbody>
                <tr>
                    <th class="text-muted fw-medium" style="width: 150px;">Judul Buku</th>
                    <td style="width: 10px;">:</td>
                    <td class="fw-bold">{{ $book->title }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Slug</th>
                    <td>:</td>
                    <td class="fw-bold"><code>{{ $book->slug }}</code></td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">ISBN</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->isbn ?: '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Kategori</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->category?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Penulis</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->author?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Penerbit</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->publisher?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Tahun Terbit</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->publication_year ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Jumlah Halaman</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->pages ? $book->pages . ' halaman' : '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Bahasa</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->language }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Lokasi Rak</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->shelf_location ?: '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Eksemplar</th>
                    <td>:</td>
                    <td class="fw-bold">
                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                            {{ $book->available_copies_count }} tersedia dari {{ $book->copies_count }} total
                        </span>
                    </td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Sinopsis</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->synopsis ?: '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Dibuat Pada</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Diperbarui Pada</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $book->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
