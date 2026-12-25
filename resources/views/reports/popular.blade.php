<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    @include('reports._nav')

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="dash-card h-100">
                <h5 class="card-heading mb-3">Buku Terpopuler</h5>
                <div class="table-responsive">
                    <table class="table table-bordered dash-table align-middle w-100 mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Kategori</th>
                                <th class="text-center">Dipinjam</th>
                                <th class="text-center">Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($popularBooks as $book)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $book->title }}</div>
                                        <div class="text-muted small">{{ $book->author?->name ?? '-' }}</div>
                                    </td>
                                    <td>{{ $book->category?->name ?? '-' }}</td>
                                    <td class="text-center fw-bold">{{ $book->borrowings_count }}x</td>
                                    <td class="text-center text-nowrap">
                                        <i class="fa-solid fa-star text-warning me-1"></i>
                                        {{ number_format((float) ($book->average_rating ?? 0), 1) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted small">Belum ada data peminjaman buku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="dash-card h-100">
                <h5 class="card-heading mb-3">Anggota Paling Aktif</h5>
                <div class="table-responsive">
                    <table class="table table-bordered dash-table align-middle w-100 mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Anggota</th>
                                <th class="text-center">Total Pinjam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activeMembers as $member)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $member->user?->name ?? '-' }}</div>
                                        <div class="text-muted small">{{ $member->member_code }}</div>
                                    </td>
                                    <td class="text-center fw-bold">{{ $member->borrowings_count }}x</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted small">Belum ada data anggota.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app>
