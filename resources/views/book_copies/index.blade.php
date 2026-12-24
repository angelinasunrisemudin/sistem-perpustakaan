<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('book-copies.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="bookCopiesTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Inventaris</th>
                        <th>Judul Buku</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th>Tanggal Perolehan</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookCopies as $bookCopy)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $bookCopy->inventory_code }}</code></td>
                            <td>{{ $bookCopy->book?->title ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $bookCopy->condition_badge_class }}">
                                    {{ $bookCopy->condition_label }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $bookCopy->status_badge_class }}">
                                    {{ $bookCopy->status_label }}
                                </span>
                            </td>
                            <td>{{ $bookCopy->acquired_date?->translatedFormat('d F Y') ?? '-' }}</td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Eksemplar" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('book-copies.show', $bookCopy->id) }}"
                                        data-title="Detail Eksemplar Buku" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('book-copies.edit', $bookCopy->id) }}"
                                        class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Eksemplar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Eksemplar" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-url="{{ route('book-copies.destroy', $bookCopy->id) }}">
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
