<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('books.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="booksTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="no-sort">Sampul</th>
                        <th>Judul &amp; ISBN</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Stok Tersedia</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($books as $book)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-center">
                                <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('img/noimage-potrait.jpg') }}"
                                    alt="Sampul {{ $book->title }}" class="rounded border"
                                    style="width: 42px; height: 58px; object-fit: cover;" />
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $book->title }}</div>
                                <div class="text-muted small">
                                    ISBN: {{ $book->isbn ?: '-' }}
                                    @if ($book->shelf_location)
                                        &middot; Rak: {{ $book->shelf_location }}
                                    @endif
                                </div>
                            </td>
                            <td>{{ $book->category?->name ?? '-' }}</td>
                            <td>{{ $book->author?->name ?? '-' }}</td>
                            <td>
                                <span
                                    class="badge {{ $book->available_copies_count > 0 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}">
                                    {{ $book->available_copies_count }} / {{ $book->copies_count }} tersedia
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Buku" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('books.show', $book->id) }}"
                                        data-title="Detail Buku" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('books.edit', $book->id) }}"
                                        class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Buku">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Buku" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('books.destroy', $book->id) }}">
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
</x-app>
