<style>
    @media print {
        .topbar,
        .sidebar,
        .sidebar-backdrop,
        .app-footer,
        .no-print {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
        }

        .dash-card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }
    }
</style>

<div class="dash-card mb-4 no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <ul class="nav nav-pills gap-1">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('reports.index', 'reports.inventory') ? 'active' : '' }}"
                    href="{{ route('reports.inventory') }}">
                    <i class="fa-solid fa-boxes-stacked me-1"></i>Inventaris Buku
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('reports.circulations') ? 'active' : '' }}"
                    href="{{ route('reports.circulations') }}">
                    <i class="fa-solid fa-repeat me-1"></i>Sirkulasi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('reports.fines') ? 'active' : '' }}"
                    href="{{ route('reports.fines') }}">
                    <i class="fa-solid fa-money-bill-wave me-1"></i>Denda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('reports.popular') ? 'active' : '' }}"
                    href="{{ route('reports.popular') }}">
                    <i class="fa-solid fa-trophy me-1"></i>Terpopuler
                </a>
            </li>
        </ul>

        <div class="d-flex gap-2">
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-outline-success btn-sm">
                <i class="fa-solid fa-file-csv me-1"></i>Ekspor CSV
            </a>
            <button type="button" class="btn btn-brand btn-sm" onclick="window.print()">
                <i class="fa-solid fa-print me-1"></i>Cetak
            </button>
        </div>
    </div>
</div>
