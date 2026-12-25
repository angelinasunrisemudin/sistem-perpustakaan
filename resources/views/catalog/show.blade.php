<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-bold">Detail Buku: {{ $book->title }}</span>
        <a href="{{ route('catalog.index') }}" class="btn btn-light border btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Katalog
        </a>
    </div>

    <div class="dash-card mb-4">
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('img/logo.png') }}"
                    alt="Sampul {{ $book->title }}" class="rounded w-100 border object-fit-cover"
                    style="max-height: 320px;">
            </div>
            <div class="col-md-9">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        {{ $book->category?->name ?? '-' }}
                    </span>
                    @if ($book->available_copies_count > 0)
                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                            {{ $book->available_copies_count }} dari {{ $book->copies_count }} Eksemplar Tersedia
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                            Stok Tersedia Kosong (0 dari {{ $book->copies_count }})
                        </span>
                    @endif
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                        <i class="fa-solid fa-star me-1"></i>
                        {{ number_format((float) ($book->average_rating ?? 0), 1) }}
                        ({{ $book->visible_reviews_count }} ulasan)
                    </span>
                </div>

                <h4 class="fw-bold mb-3">{{ $book->title }}</h4>

                <table class="table table-sm table-borderless mb-3 small">
                    <tbody>
                        <tr>
                            <th class="text-muted fw-medium" style="width: 160px;">Penulis</th>
                            <td style="width: 10px;">:</td>
                            <td class="fw-bold">{{ $book->author?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">Penerbit</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $book->publisher?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">ISBN</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $book->isbn ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">Tahun Terbit</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $book->publication_year ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">Jumlah Halaman</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $book->pages ? $book->pages . ' halaman' : '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">Bahasa</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $book->language ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-medium">Lokasi Rak</th>
                            <td>:</td>
                            <td class="fw-bold">{{ $book->shelf_location ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>

                @if ($book->synopsis)
                    <div class="mb-3">
                        <div class="small fw-semibold text-muted mb-1">Sinopsis</div>
                        <p class="small mb-0">{{ $book->synopsis }}</p>
                    </div>
                @endif

                @if ($member)
                    <div class="pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                        @if ($activeReservation)
                            <span class="badge {{ $activeReservation->status_badge_class }} p-2">
                                <i class="fa-solid fa-calendar-check me-1"></i>
                                Anda memiliki reservasi aktif ({{ $activeReservation->reservation_code }} — {{ $activeReservation->status_label }})
                            </span>
                            <a href="{{ route('member.reservations.index') }}" class="btn btn-light border btn-sm">
                                Kelola Reservasi Saya
                            </a>
                        @else
                            <form action="{{ route('member.reservations.store') }}" method="post" class="d-inline">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <button type="submit" class="btn btn-brand">
                                    <i class="fa-solid fa-bookmark"></i>
                                    <span>Ajukan Reservasi</span>
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Daftar Unit Eksemplar -->
    <div class="dash-card mb-4">
        <h5 class="card-heading mb-3">Daftar Unit Eksemplar</h5>
        <div class="table-responsive">
            <table class="table table-bordered dash-table align-middle w-100 mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Inventaris</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($book->copies as $copy)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $copy->inventory_code }}</td>
                            <td>
                                <span class="badge {{ $copy->condition_badge_class }}">
                                    {{ $copy->condition_label }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $copy->status_badge_class }}">
                                    {{ $copy->status_label }}
                                </span>
                            </td>
                            <td>{{ $copy->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted small">Belum ada data eksemplar buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Ulasan Anggota -->
    <div class="dash-card">
        <h5 class="card-heading mb-3">Ulasan Anggota ({{ $book->visible_reviews_count }})</h5>

        @if ($member && $hasBorrowed)
            <div class="p-3 bg-light rounded border mb-4">
                <h6 class="fw-bold mb-2">
                    {{ $existingReview ? 'Perbarui Ulasan Anda' : 'Tulis Ulasan Anda' }}
                </h6>
                <form action="{{ route('catalog.review', $book->slug) }}" method="post" class="form dash-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="rating" class="form-label small fw-semibold">
                                Rating <span class="text-danger">*</span>
                            </label>
                            <select name="rating" id="rating"
                                class="form-select @error('rating') is-invalid @enderror" required
                                data-parsley-required-message="Rating wajib dipilih.">
                                <option value="">Pilih Rating</option>
                                @for ($r = 5; $r >= 1; $r--)
                                    <option value="{{ $r }}"
                                        @selected(old('rating', $existingReview?->rating) == $r)>
                                        {{ $r }} Bintang
                                    </option>
                                @endfor
                            </select>
                            @error('rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-8">
                            <label for="review" class="form-label small fw-semibold">Ulasan</label>
                            <textarea name="review" id="review" rows="2"
                                class="form-control @error('review') is-invalid @enderror"
                                placeholder="Bagikan pendapat Anda tentang buku ini...">{{ old('review', $existingReview?->review) }}</textarea>
                            @error('review')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-brand btn-sm">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>{{ $existingReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        @elseif ($member)
            <div class="alert alert-info small mb-4">
                <i class="fa-solid fa-circle-info me-1"></i>
                Anda dapat memberikan ulasan setelah pernah meminjam buku ini.
            </div>
        @endif

        @forelse ($book->visibleReviews as $review)
            <div class="border-bottom pb-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="fw-semibold">
                        {{ $review->member?->user?->name ?? 'Anggota' }}
                        <span class="text-muted small fw-normal">({{ $review->member?->member_code ?? '-' }})</span>
                    </div>
                    <div class="text-muted small">
                        {{ $review->created_at?->translatedFormat('d F Y') ?? '-' }}
                    </div>
                </div>
                <div class="text-warning small mb-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                    @endfor
                </div>
                @if ($review->review)
                    <p class="small mb-0 text-secondary">{{ $review->review }}</p>
                @endif
            </div>
        @empty
            <p class="text-muted small mb-0">Belum ada ulasan untuk buku ini.</p>
        @endforelse
    </div>
</x-app>
