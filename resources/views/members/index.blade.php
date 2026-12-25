<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('members.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="membersTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Anggota</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Identitas</th>
                        <th>Status</th>
                        <th>Kuota Pinjam</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($members as $member)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $member->member_code }}</td>
                            <td>{{ $member->user?->name ?? '-' }}</td>
                            <td>{{ $member->user?->email ?? '-' }}</td>
                            <td>{{ $member->identity_number ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $member->status_badge_class }}">
                                    {{ $member->status_label }}
                                </span>
                            </td>
                            <td>{{ $member->max_borrow_quota }} buku</td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Anggota" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('members.show', $member->id) }}"
                                        data-title="Detail Anggota" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('members.edit', $member->id) }}"
                                        class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Anggota">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Anggota" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-url="{{ route('members.destroy', $member->id) }}">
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
