<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">

        <a href="{{ route('user.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="usersTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->role === 'Admin')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        {{ $user->role }}
                                    </span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        {{ $user->role }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail User" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('user.show', $user->id) }}" data-title="Detail User"
                                        data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('user.edit', $user->id) }}" class="btn-action btn-action-edit"
                                        title="Ubah" aria-label="Ubah User">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus User" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('user.destroy', $user->id) }}">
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

    @push('modals')
    @endpush

    @push('scripts')
    @endpush
</x-app>
