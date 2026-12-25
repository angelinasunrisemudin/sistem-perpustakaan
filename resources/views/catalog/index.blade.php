<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card mb-4">
        <form action="{{ route('catalog.index') }}" method="get" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label small fw-semibold">Cari Judul atau ISBN</label>
                <input type="text" name="q" id="q" class="form-control"
                    value="{{ $filters['q'] }}" placeholder="Ketik judul buku atau ISBN...">
            </div>
            <div class="col-md-2">
                <label for="category_id" class="form-label small fw-semibold">Kategori</label>
                <select name="category_id" id="category_id" class="form-select select2-default">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($filters['category_id'] == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="author_id" class="form-label small fw-semibold">Penulis</label>
                <select name="author_id" id="author_id" class="form-select select2-default">
                    <option value="">Semua Penulis</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" @selected($filters['author_id'] == $author->id)>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="publisher_id" class="form-label small fw-semibold">Penerbit</label>
                <select name="publisher_id" id="publisher_id" class="form-select select2-default">
                    <option value="">Semua Penerbit</option>
                    @foreach ($publishers as $publisher)
                        <option value="{{ $publisher->id }}" @selected($filters['publisher_id'] == $publisher->id)>
                            {{ $publisher->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-brand w-100">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Cari</span>
                </button>
                <a href="{{ route('catalog.index') }}" class="btn btn-light border" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    @if ($books->isEmpty())
        <div class="dash-card text-center py-5">
            <i class="fa-solid fa-book-open fa-2x text-muted mb-3"></i>
            <h6 class="fw-bold mb-1">Buku tidak ditemukan</h6>
            <p class="text-muted small mb-0">Coba ubah kata kunci atau filter pencarian Anda.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach ($books as $book)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="dash-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="mb-3 text-center bg-light rounded overflow-hidden" style="height: 200px;">
                                <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('img/logo.png') }}"
                                    alt="Sampul {{ $book->title }}" class="w-100 h-100 object-fit-cover">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $book->category?->name ?? 'Umum' }}
                                </span>
                                @if ($book->available_copies_count > 0)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        Tersedia ({{ $book->available_copies_count }})
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                        Kosong
                                    </span>
                                @endif
                            </div>

                            <h6 class="fw-bold mb-1">{{ $book->title }}</h6>
                            <div class="text-muted small mb-2">
                                <i class="fa-solid fa-feather-pointed fa-fw me-1"></i>{{ $book->author?->name ?? '-' }}
                            </div>
                            <div class="text-muted small mb-2">
                                <i class="fa-solid fa-building fa-fw me-1"></i>{{ $book->publisher?->name ?? '-' }}
                                ({{ $book->publication_year ?? '-' }})
                            </div>

                            <div class="small mb-3">
                                @php
                                    $avgRating = $book->average_rating ? round((float) $book->average_rating, 1) : 0;
                                @endphp
                                <span class="text-warning">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa-{{ $i <= round($avgRating) ? 'solid' : 'regular' }} fa-star"></i>
                                    @endfor
                                </span>
                                <span class="fw-semibold ms-1">{{ number_format($avgRating, 1) }}</span>
                                <span class="text-muted">({{ $book->visible_reviews_count }} ulasan)</span>
                            </div>
                        </div>

                        <a href="{{ route('catalog.show', $book->slug) }}" class="btn btn-brand w-100">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>Lihat Detail</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
    @endif
</x-app>
