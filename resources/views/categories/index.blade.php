<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('categories.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="categoriesTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $category->name }}</td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>{{ \Illuminate\Support\Str::limit($category->description, 60) ?: '-' }}</td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Kategori" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('categories.show', $category->id) }}"
                                        data-title="Detail Kategori" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                        class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Kategori">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Kategori" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('categories.destroy', $category->id) }}">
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
