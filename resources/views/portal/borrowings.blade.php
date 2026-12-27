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
        <!-- Sedang Dipinjam -->
        <div class="dash-card mb-4">
            <h5 class="card-heading mb-3">Buku Sedang Dipinjam ({{ $activeBorrowings->count() }})</h5>
            <div class="table-responsive">
                <table id="activeBorrowingsTable" class="table table-bordered dash-table datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pinjam</th>
                            <th>Judul Buku</th>
                            <th>Kode Eksemplar</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo (WITA)</th>
                            <th>Sisa / Keterlambatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activeBorrowings as $borrowing)
                            @php
                                $dueDate = $borrowing->due_date?->copy()->startOfDay();
                                $diffDays = $dueDate ? $todayWita->diffInDays($dueDate, false) : null;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $borrowing->borrowing_code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $borrowing->bookCopy?->book?->title ?? '-' }}</div>
                                    <div class="text-muted small">{{ $borrowing->bookCopy?->book?->author?->name ?? '-' }}</div>
                                </td>
                                <td>{{ $borrowing->bookCopy?->inventory_code ?? '-' }}</td>
                                <td class="text-nowrap">{{ $borrowing->borrowed_at?->timezone('Asia/Makassar')->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="text-nowrap">{{ $borrowing->due_date?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="text-nowrap">
                                    @if ($diffDays === null)
                                        -
                                    @elseif ($diffDays < 0)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                            Terlambat {{ abs($diffDays) }} hari
                                        </span>
                                    @elseif ($diffDays === 0)
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                            Jatuh tempo hari ini
                                        </span>
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info-subtle">
                                            {{ $diffDays }} hari lagi
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $borrowing->status_badge_class }}">
                                        {{ $borrowing->status_label }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('borrowings.receipt', $borrowing->id) }}" target="_blank"
                                        rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary"
                                        title="Cetak Struk Peminjaman">
                                        <i class="fa-solid fa-print me-1"></i>Struk
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Peminjaman -->
        <div class="dash-card">
            <h5 class="card-heading mb-3">Riwayat Peminjaman</h5>
            <div class="table-responsive">
                <table id="historyBorrowingsTable" class="table table-bordered dash-table datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pinjam</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Kondisi Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($historyBorrowings as $borrowing)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $borrowing->borrowing_code }}</td>
                                <td>{{ $borrowing->bookCopy?->book?->title ?? '-' }}</td>
                                <td class="text-nowrap">{{ $borrowing->borrowed_at?->timezone('Asia/Makassar')->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="text-nowrap">{{ $borrowing->returned_at?->timezone('Asia/Makassar')->translatedFormat('d M Y') ?? '-' }}</td>
                                <td>{{ $borrowing->return_condition_label ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $borrowing->status_badge_class }}">
                                        {{ $borrowing->status_label }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('borrowings.receipt', $borrowing->id) }}" target="_blank"
                                        rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary"
                                        title="Cetak Struk Peminjaman">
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
