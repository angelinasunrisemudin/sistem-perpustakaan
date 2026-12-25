<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    @include('reports._nav')

    <div class="dash-card mb-4 no-print">
        <form action="{{ route('reports.fines') }}" method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold">Status Denda</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="unpaid" @selected($status === 'unpaid')>Belum Lunas</option>
                    <option value="paid" @selected($status === 'paid')>Lunas</option>
                    <option value="waived" @selected($status === 'waived')>Dibebaskan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="start_date" class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-brand">
                    <i class="fa-solid fa-filter me-1"></i>Filter
                </button>
                <a href="{{ route('reports.fines') }}" class="btn btn-light border">Reset</a>
            </div>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Total Nilai Denda</div>
                <div class="metric-value-md">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Pemasukan Lunas</div>
                <div class="metric-value-md text-success">Rp {{ number_format($summary['paid_amount'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Belum Lunas</div>
                <div class="metric-value-md text-danger">Rp {{ number_format($summary['unpaid_amount'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="dash-card kpi-card h-100">
                <div class="text-muted small">Dibebaskan</div>
                <div class="metric-value-md text-secondary">Rp {{ number_format($summary['waived_amount'], 0, ',', '.') }}</div>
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
                        <th>Jenis</th>
                        <th>Terlambat</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Tgl Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($fines as $fine)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $fine->borrowing?->borrowing_code ?? '-' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $fine->member?->user?->name ?? '-' }}</div>
                                <div class="text-muted small">{{ $fine->member?->member_code ?? '-' }}</div>
                            </td>
                            <td>{{ $fine->borrowing?->bookCopy?->book?->title ?? '-' }}</td>
                            <td>{{ $fine->fine_type_label }}</td>
                            <td>{{ $fine->late_days }} hari</td>
                            <td class="fw-semibold text-nowrap">{{ $fine->formatted_amount }}</td>
                            <td>
                                <span class="badge {{ $fine->status_badge_class }}">{{ $fine->status_label }}</span>
                            </td>
                            <td class="text-nowrap">{{ $fine->paid_at?->timezone('Asia/Makassar')->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted small">Tidak ada data denda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app>
