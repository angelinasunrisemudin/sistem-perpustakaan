<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="container-fluid px-0">
        @if (auth()->user()->role === 'Admin')
            <!-- ROW 1: Hero Welcome Banner + Distribusi User -->
            <div class="row g-4 mb-4">
                <div class="col-xl-8 col-lg-7">
                    <div class="hero-card h-100">
                        <div class="hero-content">
                            <h1 class="hero-title">
                                Selamat Datang, {{ auth()->user()->name }}
                                <span class="sun-badge" aria-hidden="true">☀️</span>
                            </h1>
                            <p class="hero-subtitle">
                                Role Anda adalah <strong>{{ auth()->user()->role }}</strong>. Pantau sirkulasi
                                perpustakaan, kelola koleksi buku, dan awasi denda serta reservasi secara real-time.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('borrowings.index') }}" class="btn btn-lime">
                                    Kelola Peminjaman
                                    <i class="fa-solid fa-arrow-right ms-2"></i>
                                </a>
                                <a href="{{ route('reports.inventory') }}" class="btn btn-light border">
                                    Lihat Laporan
                                </a>
                            </div>
                        </div>

                        <div class="hero-illustration mb-0 d-flex justify-content-center align-items-center">
                            <img src="{{ auth()->user()?->avatar ? asset('storage/' . auth()->user()->avatar) : asset('img/noprofil.png') }}"
                                alt="Foto {{ auth()->user()->name }}"
                                class="rounded object-fit-cover border border-3 border-white shadow" width="220"
                                height="220" />
                        </div>
                    </div>
                </div>

                <!-- Grafik User Berdasarkan Role -->
                <div class="col-xl-4 col-lg-5">
                    <div class="dash-card h-100 d-flex flex-column justify-content-between">
                        <h2 class="card-heading mb-3">Distribusi Pengguna</h2>

                        <div class="donut-container my-2">
                            <canvas id="userRoleChart"></canvas>
                            <div class="donut-center-label">
                                <div class="donut-sub">Total</div>
                                <div class="donut-total">{{ number_format($totalUsers) }}</div>
                            </div>
                        </div>

                        @php
                            $adminPct = $totalUsers > 0 ? round(($adminCount / $totalUsers) * 100, 1) : 0;
                            $anggotaPct = $totalUsers > 0 ? round(($anggotaCount / $totalUsers) * 100, 1) : 0;
                        @endphp

                        <div class="visit-breakdown mt-3">
                            <div class="visit-row">
                                <span class="legend-item fw-medium">
                                    <span class="dot dot-dark-green"></span>
                                    Admin
                                </span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold">{{ number_format($adminCount) }}</span>
                                    <span class="trend-badge trend-up">{{ $adminPct }}%</span>
                                </div>
                            </div>

                            <div class="visit-row">
                                <span class="legend-item fw-medium">
                                    <span class="dot dot-amber"></span>
                                    Anggota
                                </span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold">{{ number_format($anggotaCount) }}</span>
                                    <span class="trend-badge trend-up">{{ $anggotaPct }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ROW 2: KPI Cards Admin -->
            <div class="row g-4 mb-4">
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Judul Buku</h3>
                            <div class="kpi-icon-box kpi-icon-green">
                                <i class="fa-solid fa-book"></i>
                            </div>
                        </div>
                        <div class="metric-value-md">{{ number_format($adminStats['total_books']) }}</div>
                        <div class="text-muted-soft small mt-1">Total judul terdaftar</div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Eksemplar</h3>
                            <div class="kpi-icon-box kpi-icon-teal">
                                <i class="fa-solid fa-barcode"></i>
                            </div>
                        </div>
                        <div class="metric-value-md">
                            {{ number_format($adminStats['available_copies']) }}
                            <span class="fs-6 text-muted fw-normal">/ {{ number_format($adminStats['borrowed_copies']) }}</span>
                        </div>
                        <div class="text-muted-soft small mt-1">Tersedia / Dipinjam</div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Peminjaman Aktif</h3>
                            <div class="kpi-icon-box kpi-icon-green">
                                <i class="fa-solid fa-hand-holding-hand"></i>
                            </div>
                        </div>
                        <div class="metric-value-md">{{ number_format($adminStats['active_borrowings']) }}</div>
                        <div class="text-muted-soft small mt-1">Sedang berjalan</div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Jatuh Tempo</h3>
                            <div class="kpi-icon-box kpi-icon-amber">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                        </div>
                        <div class="metric-value-md text-danger">{{ number_format($adminStats['due_or_overdue_today']) }}</div>
                        <div class="text-muted-soft small mt-1">Hari ini & terlambat</div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Denda Belum Lunas</h3>
                            <div class="kpi-icon-box kpi-icon-amber">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>
                        </div>
                        <div class="fw-bold fs-5 text-danger">
                            Rp {{ number_format($adminStats['unpaid_fines_total'], 0, ',', '.') }}
                        </div>
                        <div class="text-muted-soft small mt-1">Menunggu pembayaran</div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Reservasi Pending</h3>
                            <div class="kpi-icon-box kpi-icon-teal">
                                <i class="fa-solid fa-calendar-check"></i>
                            </div>
                        </div>
                        <div class="metric-value-md">{{ number_format($adminStats['pending_reservations']) }}</div>
                        <div class="text-muted-soft small mt-1">Menunggu diproses</div>
                    </div>
                </div>
            </div>

            <!-- ROW 3: Grafik Tren Peminjaman Bulanan -->
            <div class="dash-card">
                <h2 class="card-heading mb-3">Tren Peminjaman Bulanan (6 Bulan Terakhir)</h2>
                <div style="height: 280px;">
                    <canvas id="borrowingTrendChart"></canvas>
                </div>
            </div>
        @else
            <!-- DASHBOARD ANGGOTA -->
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="hero-card">
                        <div class="hero-content">
                            <h1 class="hero-title">
                                Selamat Datang, {{ auth()->user()->name }}
                                <span class="sun-badge" aria-hidden="true">📚</span>
                            </h1>
                            <p class="hero-subtitle">
                                Jelajahi koleksi buku perpustakaan, pantau peminjaman dan jatuh tempo Anda, serta
                                ajukan reservasi buku favorit dengan mudah.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('catalog.index') }}" class="btn btn-lime">
                                    Jelajahi Katalog Buku
                                    <i class="fa-solid fa-arrow-right ms-2"></i>
                                </a>
                                <a href="{{ route('member.borrowings.index') }}" class="btn btn-light border">
                                    Peminjaman Saya
                                </a>
                            </div>
                        </div>
                        <div class="hero-illustration mb-0 d-flex justify-content-center align-items-center">
                            <img src="{{ auth()->user()?->avatar ? asset('storage/' . auth()->user()->avatar) : asset('img/noprofil.png') }}"
                                alt="Foto {{ auth()->user()->name }}"
                                class="rounded object-fit-cover border border-3 border-white shadow" width="180"
                                height="180" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- KPI Cards Anggota -->
            <div class="row g-4 mb-4">
                <div class="col-md-3 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Sedang Dipinjam</h3>
                            <div class="kpi-icon-box kpi-icon-green">
                                <i class="fa-solid fa-book-reader"></i>
                            </div>
                        </div>
                        <div class="metric-value-md">{{ number_format($memberStats['active_borrowings']) }}</div>
                        <div class="text-muted-soft small mt-1">Buku aktif saat ini</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Jatuh Tempo Terdekat</h3>
                            <div class="kpi-icon-box kpi-icon-amber">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                        </div>
                        <div class="fw-bold fs-5">
                            {{ $memberStats['nearest_due_date']?->translatedFormat('d M Y') ?? '-' }}
                        </div>
                        <div class="text-muted-soft small mt-1">Batas pengembalian terdekat</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Denda Belum Dibayar</h3>
                            <div class="kpi-icon-box kpi-icon-amber">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>
                        </div>
                        <div class="fw-bold fs-5 {{ $memberStats['unpaid_fines_total'] > 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($memberStats['unpaid_fines_total'], 0, ',', '.') }}
                        </div>
                        <div class="text-muted-soft small mt-1">Tagihan aktif Anda</div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="dash-card kpi-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="card-heading mb-0 small">Reservasi Aktif</h3>
                            <div class="kpi-icon-box kpi-icon-teal">
                                <i class="fa-solid fa-bookmark"></i>
                            </div>
                        </div>
                        <div class="metric-value-md">{{ number_format($memberStats['active_reservations']) }}</div>
                        <div class="text-muted-soft small mt-1">
                            {{ $memberStats['ready_reservations'] }} siap diambil
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rekomendasi Buku Populer -->
            <div class="dash-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="card-heading mb-0">Rekomendasi Buku Populer</h2>
                    <a href="{{ route('catalog.index') }}" class="btn btn-brand btn-sm">
                        Lihat Semua Katalog
                    </a>
                </div>

                <div class="row g-3">
                    @forelse ($recommendedBooks as $book)
                        <div class="col-xl-3 col-md-6">
                            <div class="border rounded p-3 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            {{ $book->category?->name ?? 'Umum' }}
                                        </span>
                                        <span class="small text-warning fw-semibold">
                                            <i class="fa-solid fa-star me-1"></i>
                                            {{ number_format((float) ($book->average_rating ?? 0), 1) }}
                                        </span>
                                    </div>
                                    <h6 class="fw-bold mb-1">{{ $book->title }}</h6>
                                    <div class="text-muted small mb-2">{{ $book->author?->name ?? '-' }}</div>
                                    <div class="text-muted small mb-3">
                                        Dipinjam {{ $book->borrowings_count }}x &bull;
                                        Tersedia {{ $book->available_copies_count }}
                                    </div>
                                </div>
                                <a href="{{ route('catalog.show', $book->slug) }}" class="btn btn-outline-success btn-sm w-100">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-muted small">Belum ada data buku untuk direkomendasikan.</div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>

    @push('modals')
    @endpush

    @push('scripts')
        @if (auth()->user()->role === 'Admin')
            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    const roleCtx = document.getElementById("userRoleChart");
                    if (roleCtx && typeof Chart !== "undefined") {
                        new Chart(roleCtx, {
                            type: "doughnut",
                            data: {
                                labels: ["Admin", "Anggota"],
                                datasets: [{
                                    data: [{{ $adminCount }}, {{ $anggotaCount }}],
                                    backgroundColor: ["#165d4b", "#f5b638"],
                                    hoverOffset: 5,
                                    borderWidth: 0
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                cutout: "76%",
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: "#1e293b",
                                        padding: 10,
                                        cornerRadius: 8
                                    }
                                }
                            }
                        });
                    }

                    const trendCtx = document.getElementById("borrowingTrendChart");
                    if (trendCtx && typeof Chart !== "undefined") {
                        new Chart(trendCtx, {
                            type: "bar",
                            data: {
                                labels: @json($monthlyLabels),
                                datasets: [{
                                    label: "Jumlah Peminjaman",
                                    data: @json($monthlyCounts),
                                    backgroundColor: "#165d4b",
                                    borderRadius: 6
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: { precision: 0 }
                                    }
                                }
                            }
                        });
                    }
                });
            </script>
        @endif
    @endpush
</x-app>
