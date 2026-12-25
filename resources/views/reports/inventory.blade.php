<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    @include('reports._nav')

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Total Judul Buku</div>
                <div class="metric-value-md">{{ number_format($summary['total_books']) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Total Eksemplar</div>
                <div class="metric-value-md">{{ number_format($summary['total_copies']) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Tersedia / Dipinjam</div>
                <div class="metric-value-md text-success">
                    {{ number_format($summary['available']) }}
                    <span class="text-muted fs-6">/ {{ number_format($summary['borrowed']) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Rusak / Hilang</div>
                <div class="metric-value-md text-danger">{{ number_format($summary['damaged_or_lost']) }}</div>
            </div>
        </div>
    </div>

    <div class="dash-card">
        <div class="table-responsive">
            <table class="table table-bordered dash-table align-middle w-100 mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Tersedia</th>
                        <th class="text-center">Dipinjam</th>
                        <th class="text-center">Reservasi</th>
                        <th class="text-center">Baik / Cukup / Rusak</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-semibold">{{ $book->title }}</div>
                                <div class="text-muted small">{{ $book->isbn ?? '-' }}</div>
                            </td>
                            <td>{{ $book->category?->name ?? '-' }}</td>
                            <td>{{ $book->author?->name ?? '-' }}</td>
                            <td class="text-center fw-bold">{{ $book->copies_count }}</td>
                            <td class="text-center text-success fw-semibold">{{ $book->available_count }}</td>
                            <td class="text-center text-primary fw-semibold">{{ $book->borrowed_count }}</td>
                            <td class="text-center text-info fw-semibold">{{ $book->reserved_count }}</td>
                            <td class="text-center text-nowrap">
                                <span class="badge bg-success-subtle text-success">{{ $book->good_condition_count }}</span>
                                <span class="badge bg-warning-subtle text-warning">{{ $book->fair_condition_count }}</span>
                                <span class="badge bg-danger-subtle text-danger">{{ $book->damaged_condition_count }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted small">Belum ada data inventaris buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app>
