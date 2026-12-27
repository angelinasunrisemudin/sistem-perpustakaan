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
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="dash-card kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="card-heading mb-0">Total Denda Belum Lunas</h6>
                        <div class="kpi-icon-box kpi-icon-amber">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                    </div>
                    <div class="metric-value-md text-danger">
                        Rp {{ number_format($totalUnpaid, 0, ',', '.') }}
                    </div>
                    <div class="text-muted-soft small mt-1">Segera selesaikan di meja layanan perpustakaan</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dash-card kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="card-heading mb-0">Total Denda Sudah Dibayar</h6>
                        <div class="kpi-icon-box kpi-icon-green">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                    <div class="metric-value-md text-success">
                        Rp {{ number_format($totalPaid, 0, ',', '.') }}
                    </div>
                    <div class="text-muted-soft small mt-1">Akumulasi denda yang telah lunas</div>
                </div>
            </div>
        </div>

        <div class="dash-card">
            <h5 class="card-heading mb-3">Rincian & Riwayat Denda</h5>
            <div class="table-responsive">
                <table id="memberFinesTable" class="table table-bordered dash-table datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pinjam</th>
                            <th>Judul Buku</th>
                            <th>Jenis Denda</th>
                            <th>Hari Terlambat</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Tanggal Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($fines as $fine)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $fine->borrowing?->borrowing_code ?? '-' }}</td>
                                <td>{{ $fine->borrowing?->bookCopy?->book?->title ?? '-' }}</td>
                                <td>{{ $fine->fine_type_label }}</td>
                                <td>{{ $fine->late_days }} hari</td>
                                <td class="fw-semibold">{{ $fine->formatted_amount }}</td>
                                <td>
                                    <span class="badge {{ $fine->status_badge_class }}">
                                        {{ $fine->status_label }}
                                    </span>
                                </td>
                                <td class="text-nowrap">{{ $fine->paid_at?->timezone('Asia/Makassar')->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('fines.receipt', $fine->id) }}" target="_blank"
                                        rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary"
                                        title="Cetak Struk Denda">
                                        <i class="fa-solid fa-print me-1"></i>Struk
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-app>
