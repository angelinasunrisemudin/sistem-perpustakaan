<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <div class="table-responsive">
            <table id="reviewsTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Buku</th>
                        <th>Anggota</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reviews as $review)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $review->book?->title ?? '-' }}</div>
                                <div class="text-muted small">{{ $review->book?->isbn ?? '-' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $review->member?->user?->name ?? '-' }}</div>
                                <div class="text-muted small">{{ $review->member?->member_code ?? '-' }}</div>
                            </td>
                            <td class="text-nowrap">
                                <span class="text-warning">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                                    @endfor
                                </span>
                                <span class="small fw-semibold ms-1">({{ $review->rating }}/5)</span>
                            </td>
                            <td>{{ $review->review ? \Illuminate\Support\Str::limit($review->review, 100) : '-' }}</td>
                            <td>
                                @if ($review->is_visible)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Ditampilkan</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Disembunyikan</span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $review->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <form action="{{ route('reviews.update', $review->id) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="is_visible" value="{{ $review->is_visible ? 0 : 1 }}">
                                        <button type="submit"
                                            class="btn-action {{ $review->is_visible ? 'btn-action-edit' : 'btn-action-detail' }}"
                                            title="{{ $review->is_visible ? 'Sembunyikan Ulasan' : 'Tampilkan Ulasan' }}"
                                            aria-label="{{ $review->is_visible ? 'Sembunyikan Ulasan' : 'Tampilkan Ulasan' }}">
                                            <i class="fa-solid {{ $review->is_visible ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Ulasan" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('reviews.destroy', $review->id) }}"
                                        data-message="Apakah Anda yakin ingin menghapus ulasan ini?">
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
