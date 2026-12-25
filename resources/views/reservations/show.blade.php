<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 170px;">Kode Reservasi</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold"><code>{{ $reservation->reservation_code }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Anggota</th>
            <td>:</td>
            <td class="fw-bold">{{ $reservation->member?->user?->name ?? '-' }} ({{ $reservation->member?->member_code ?? '-' }})</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Judul Buku</th>
            <td>:</td>
            <td class="fw-bold">{{ $reservation->book?->title ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Eksemplar Dialokasikan</th>
            <td>:</td>
            <td class="fw-bold">
                @if ($reservation->bookCopy)
                    <code>{{ $reservation->bookCopy->inventory_code }}</code>
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tanggal Reservasi</th>
            <td>:</td>
            <td class="fw-bold">{{ $reservation->reserved_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Batas Pengambilan</th>
            <td>:</td>
            <td class="fw-bold">{{ $reservation->expires_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status</th>
            <td>:</td>
            <td class="fw-bold">
                <span class="badge {{ $reservation->status_badge_class }}">{{ $reservation->status_label }}</span>
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Catatan</th>
            <td>:</td>
            <td class="fw-bold">{{ $reservation->notes ?: '-' }}</td>
        </tr>
    </tbody>
</table>

@if ($reservation->status === 'pending')
    <hr class="my-3" />
    <h6 class="fw-bold small mb-2">Tandai Siap Diambil (Alokasi Eksemplar)</h6>
    @if ($availableCopies->isNotEmpty())
        <form action="{{ route('reservations.ready', $reservation->id) }}" method="post" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-8">
                <label for="readyBookCopyId" class="form-label small mb-1">Pilih Eksemplar Tersedia</label>
                <select name="book_copy_id" id="readyBookCopyId" class="form-select form-select-sm" required>
                    @foreach ($availableCopies as $copy)
                        <option value="{{ $copy->id }}">{{ $copy->inventory_code }} ({{ $copy->condition_label }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-brand btn-sm w-100">
                    <i class="fa-solid fa-check"></i>
                    <span>Siap Diambil</span>
                </button>
            </div>
        </form>
    @else
        <div class="alert alert-warning mb-0 small py-2">
            Belum ada eksemplar berstatus tersedia untuk buku ini.
        </div>
    @endif
@endif
