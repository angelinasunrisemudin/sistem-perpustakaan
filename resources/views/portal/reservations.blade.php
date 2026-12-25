<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    @if (! $member)
        <div class="dash-card">
            <div class="alert alert-warning mb-0 small">
                Profil keanggotaan Anda belum terdaftar. Silakan hubungi Admin perpustakaan.
            </div>
        </div>
    @else
        <!-- Form Ajukan Reservasi -->
        <div class="dash-card mb-4">
            <h5 class="card-heading mb-3">Ajukan Reservasi Buku</h5>
            <form action="{{ route('member.reservations.store') }}" method="post" class="form dash-form">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="book_id" class="form-label small fw-semibold">
                            Judul Buku <span class="text-danger">*</span>
                        </label>
                        <select name="book_id" id="book_id"
                            class="form-select select2-default @error('book_id') is-invalid @enderror" required
                            data-parsley-required-message="Judul buku wajib dipilih.">
                            <option value="">Pilih Judul Buku</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                                    {{ $book->title }} ({{ $book->isbn ?? 'Tanpa ISBN' }})
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-5">
                        <label for="notes" class="form-label small fw-semibold">Catatan</label>
                        <input type="text" name="notes" id="notes"
                            class="form-control @error('notes') is-invalid @enderror"
                            value="{{ old('notes') }}" placeholder="Catatan tambahan (opsional)">
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-brand w-100">
                            <i class="fa-solid fa-bookmark"></i>
                            <span>Ajukan</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Daftar Reservasi Saya -->
        <div class="dash-card">
            <h5 class="card-heading mb-3">Daftar Reservasi Saya</h5>
            <div class="table-responsive">
                <table id="memberReservationsTable" class="table table-bordered dash-table datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Reservasi</th>
                            <th>Judul Buku</th>
                            <th>Eksemplar</th>
                            <th>Tanggal Reservasi</th>
                            <th>Batas Pengambilan</th>
                            <th>Status</th>
                            <th class="text-center no-sort">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservations as $reservation)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $reservation->reservation_code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $reservation->book?->title ?? '-' }}</div>
                                    <div class="text-muted small">{{ $reservation->book?->author?->name ?? '-' }}</div>
                                </td>
                                <td>{{ $reservation->bookCopy?->inventory_code ?? '-' }}</td>
                                <td class="text-nowrap">{{ $reservation->reserved_at?->timezone('Asia/Makassar')->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                                <td class="text-nowrap">{{ $reservation->expires_at?->timezone('Asia/Makassar')->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $reservation->status_badge_class }}">
                                        {{ $reservation->status_label }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    @if (in_array($reservation->status, ['pending', 'ready'], true))
                                        <form action="{{ route('member.reservations.cancel', $reservation->id) }}" method="post" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Batalkan reservasi ini?')">
                                                <i class="fa-solid fa-xmark me-1"></i>Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-app>
