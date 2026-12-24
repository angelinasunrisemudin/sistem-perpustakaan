<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="container-fluid px-0">
        <!-- ROW 1: Hero Welcome Banner + Grafik User Berdasarkan Role -->
        <div class="row g-4 mb-4">
            <!-- Welcome Banner -->
            <div class="col-xl-8 col-lg-7">
                <div class="hero-card h-100">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            Selamat Datang, {{ auth()->user()->name }}
                            <span class="sun-badge" aria-hidden="true">☀️</span>
                        </h1>
                        <p class="hero-subtitle">
                            Role Anda adalah <strong>{{ auth()->user()->role }}</strong>. Kelola data dengan cepat,
                            pantau perkembangan secara real-time, dan ciptakan performa terbaik hari ini.
                        </p>
                        <a href="{{ route('dashboard.show') }}" class="btn btn-lime">
                            Lihat Profil Saya
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>

                    <!-- Foto User -->
                    <div class="hero-illustration mb-0 d-flex justify-content-center align-items-center">
                        <img src="{{ auth()->user()?->avatar ? asset('storage/' . auth()->user()->avatar) : asset('img/noprofil.png') }}"
                            alt="Foto {{ auth()->user()->name }}"
                            class="rounded object-fit-cover border border-3 border-white shadow" width="250"
                            height="250" />
                    </div>
                </div>
            </div>

            <!-- Grafik User Berdasarkan Role -->
            <div class="col-xl-4 col-lg-5">
                <div class="dash-card h-100 d-flex flex-column justify-content-between">
                    <h2 class="card-heading mb-3">Grafik User Berdasarkan Role</h2>

                    <div class="donut-container my-2">
                        <canvas id="userRoleChart"></canvas>
                        <div class="donut-center-label">
                            <div class="donut-sub">Total</div>
                            <div class="donut-total">{{ number_format($totalUsers) }}</div>
                        </div>
                    </div>

                    @php
                        $superadminPct = $totalUsers > 0 ? round(($superadminCount / $totalUsers) * 100, 1) : 0;
                        $adminPct = $totalUsers > 0 ? round(($adminCount / $totalUsers) * 100, 1) : 0;
                    @endphp

                    <div class="visit-breakdown mt-3">
                        <div class="visit-row">
                            <span class="legend-item fw-medium">
                                <span class="dot dot-dark-green"></span>
                                Superadmin
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold">{{ number_format($superadminCount) }}</span>
                                <span class="trend-badge trend-up">{{ $superadminPct }}%</span>
                            </div>
                        </div>

                        <div class="visit-row">
                            <span class="legend-item fw-medium">
                                <span class="dot dot-amber"></span>
                                Admin
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold">{{ number_format($adminCount) }}</span>
                                <span class="trend-badge trend-up">{{ $adminPct }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 2: Jumlah User Berdasarkan Role -->
        <div class="row g-4">
            <div class="col-md-4">
                <div class="dash-card kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="card-heading mb-0">Total User</h3>
                        <div class="kpi-icon-box kpi-icon-green">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="metric-value-md">{{ number_format($totalUsers) }}</span>
                    </div>
                    <div class="text-muted-soft small mt-1">Seluruh pengguna terdaftar</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dash-card kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="card-heading mb-0">Superadmin</h3>
                        <div class="kpi-icon-box kpi-icon-amber">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="metric-value-md">{{ number_format($superadminCount) }}</span>
                    </div>
                    <div class="text-muted-soft small mt-1">Pengguna dengan role Superadmin</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dash-card kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h3 class="card-heading mb-0">Admin</h3>
                        <div class="kpi-icon-box kpi-icon-teal">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="metric-value-md">{{ number_format($adminCount) }}</span>
                    </div>
                    <div class="text-muted-soft small mt-1">Pengguna dengan role Admin</div>
                </div>
            </div>
        </div>
    </div>

    @push('modals')
    @endpush

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const ctx = document.getElementById("userRoleChart");
                if (!ctx || typeof Chart === "undefined") return;

                new Chart(ctx, {
                    type: "doughnut",
                    data: {
                        labels: ["Superadmin", "Admin"],
                        datasets: [{
                            data: [{{ $superadminCount }}, {{ $adminCount }}],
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
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: "#1e293b",
                                padding: 10,
                                cornerRadius: 8,
                                titleFont: {
                                    family: "Plus Jakarta Sans",
                                    size: 12,
                                    weight: "700"
                                },
                                bodyFont: {
                                    family: "Plus Jakarta Sans",
                                    size: 12
                                },
                                callbacks: {
                                    label: (context) => {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const pct = total > 0 ? ((context.parsed / total) * 100).toFixed(
                                            1) : 0;
                                        return ` ${context.label}: ${context.parsed} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-app>
