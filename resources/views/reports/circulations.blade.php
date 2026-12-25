<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    @include('reports._nav')

    <div class="dash-card mb-4 no-print">
        <form action="{{ route('reports.circulations') }}" method="get" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="start_date" class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-brand">
                    <i class="fa-solid fa-filter me-1"></i>Terapkan Filter
                </button>
                <a href="{{ route('reports.circulations') }}" class="btn btn-light border">Reset</a>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Total Peminjaman</div>
                <div class="metric-value-md">{{ number_format($summary['total']) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Sedang Dipinjam</div>
                <div class="metric-value-md text-primary">{{ number_format($summary['active']) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Sudah Dikembalikan</div>
                <div class="metric-value-md text-success">{{ number_format($summary['returned']) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Terlambat / Hilang</div>
                <div class="metric-value-md text-danger">{{ number_format($summary['overdue_or_lost']) }}</div>
            </div>
        </div>
    </div>

    <div class="dash-card">
        <div class="table-responsive">
            <table class="table table-bordered dash-table align-middle w-100 mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pinjam</th>
                        <th>Anggota</th>
                        <th>Judul Buku</th>
                        <th>Eksemplar</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($borrowings as $borrowing)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $borrowing->borrowing_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $borrowing->member?->user?->name ?? '-' }}</div>
                                <div class="text-muted small">{{ $borrowing->member?->member_code ?? '-' }}</div>
                            </td>
                            <td>{{ $borrowing->bookCopy?->book?->title ?? '-' }}</td>
                            <td>{{ $borrowing->bookCopy?->inventory_code ?? '-' }}</td>
                            <td class="text-nowrap">{{ $borrowing->borrowed_at?->timezone('Asia/Makassar')->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="text-nowrap">{{ $borrowing->due_date?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="text-nowrap">{{ $borrowing->returned_at?->timezone('Asia/Makassar')->translatedFormat('d M Y') ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $borrowing->status_badge_class }}">{{ $borrowing->status_label }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted small">Tidak ada data sirkulasi pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app>
