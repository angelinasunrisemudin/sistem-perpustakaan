<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('publishers.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="publishersTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Penerbit</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Website</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($publishers as $publisher)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $publisher->name }}</td>
                            <td>{{ $publisher->phone ?: '-' }}</td>
                            <td>{{ $publisher->email ?: '-' }}</td>
                            <td>
                                @if ($publisher->website)
                                    <a href="{{ $publisher->website }}" target="_blank" rel="noopener noreferrer">
                                        {{ $publisher->website }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Penerbit" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('publishers.show', $publisher->id) }}"
                                        data-title="Detail Penerbit" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('publishers.edit', $publisher->id) }}"
                                        class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Penerbit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Penerbit" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('publishers.destroy', $publisher->id) }}">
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
