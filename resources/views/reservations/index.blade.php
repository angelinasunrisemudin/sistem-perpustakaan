<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('reservations.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="reservationsTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Reservasi</th>
                        <th>Anggota</th>
                        <th>Judul Buku</th>
                        <th>Eksemplar</th>
                        <th>Batas Ambil</th>
                        <th>Status</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $reservation)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $reservation->reservation_code }}</code></td>
                            <td>
                                <div class="fw-semibold">{{ $reservation->member?->user?->name ?? '-' }}</div>
                                <div class="text-muted small">{{ $reservation->member?->member_code ?? '-' }}</div>
                            </td>
                            <td>{{ $reservation->book?->title ?? '-' }}</td>
                            <td>
                                @if ($reservation->bookCopy)
                                    <code>{{ $reservation->bookCopy->inventory_code }}</code>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $reservation->expires_at?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $reservation->status_badge_class }}">
                                    {{ $reservation->status_label }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail / Siapkan"
                                        aria-label="Detail Reservasi" data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-url="{{ route('reservations.show', $reservation->id) }}"
                                        data-title="Detail Reservasi Buku" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    @if ($reservation->status === 'ready')
                                        <form action="{{ route('reservations.fulfill', $reservation->id) }}"
                                            method="post" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-action btn-action-edit"
                                                title="Penuhi Jadi Peminjaman" aria-label="Penuhi Reservasi">
                                                <i class="fa-solid fa-hand-holding-hand"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if (in_array($reservation->status, ['pending', 'ready'], true))
                                        <form action="{{ route('reservations.cancel', $reservation->id) }}"
                                            method="post" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-action btn-action-delete"
                                                title="Batalkan Reservasi" aria-label="Batalkan Reservasi">
                                                <i class="fa-solid fa-ban"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('reservations.edit', $reservation->id) }}"
                                        class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Reservasi">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    @if ($reservation->status !== 'fulfilled')
                                        <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                            aria-label="Hapus Reservasi" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-url="{{ route('reservations.destroy', $reservation->id) }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app>
