<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description"
        content="{{ $setting->description ?? 'NiceDash Analytics Dashboard untuk memantau statistik kunjungan, pendapatan, konversi, dan performa bisnis secara real-time.' }}" />
    <meta name="keywords"
        content="{{ $setting->keywords ?? 'NiceDash, dashboard, analytics, admin panel, statistik, laporan bisnis, bootstrap 5' }}" />
    <meta name="author" content="Tamus Tahir" />
    <title>{{ $setting->app_name ?? 'NiceDash' }} — {{ $title ?? '' }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png"
        href="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('img/logo.png') }}" />
    <link rel="apple-touch-icon"
        href="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('img/logo.png') }}" />

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Bootstrap 5.3 -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}" />

    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.bootstrap5.min.css') }}" />

    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('vendor/select2/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/select2/css/select2-bootstrap-5-theme.min.css') }}" />

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" />
</head>

<body>
    <!-- ======================== TOPBAR ======================== -->
    <header class="topbar" id="topbar">
        <div class="topbar-left">
            <!-- Brand using logo.png (not an icon) -->
            <a href="{{ route('dashboard.index') }}" class="brand-link"
                aria-label="{{ $setting->app_name ?? 'NiceDash' }} Home">
                <img src="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('img/logo.png') }}"
                    alt="Logo Aplikasi" class="brand-logo" />
                <span class="brand-name">{{ $setting->app_name ?? 'NiceDash' }}</span>
            </a>

            <!-- Sidebar Toggle Button -->
            <button type="button" class="btn-icon sidebar-toggle-btn" id="sidebarToggleBtn"
                title="Buka / Tutup Sidebar" aria-label="Toggle Sidebar" aria-expanded="true">
                <i class="fa-solid fa-bars"></i>
            </button>


        </div>

        <div class="topbar-right">

            <!-- Quick Switch User (Select2) -->
            <form id="switchUserForm" action="{{ route('switch-user') }}" method="post" class="d-none d-md-block"
                style="width: 240px;">
                @csrf
                <select name="user_id" id="switchUserSelect" class="form-select form-select-sm select2-default"
                    aria-label="Ganti User">
                    @foreach ($switchUsers as $switchUser)
                        <option value="{{ $switchUser->id }}" @selected(auth()->id() === $switchUser->id)>
                            {{ $switchUser->name }} ({{ $switchUser->role }})
                        </option>
                    @endforeach
                </select>
            </form>

            <!-- Notifications -->
            <div class="dropdown">
                <button type="button" class="btn-icon position-relative" data-bs-toggle="dropdown"
                    aria-expanded="false" title="Notifications" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <span class="notif-badge" id="notifCountBadge">6</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end custom-dropdown notif-dropdown p-0">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                        <h6 class="mb-0 fw-semibold">Notifications</h6>
                        <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-success"
                            id="markAllReadBtn">
                            Mark all read
                        </button>
                    </div>
                    <div class="notif-list">
                        <a href="#" class="dropdown-item py-2 px-3 border-bottom">
                            <div class="fw-medium small">New analytics report ready</div>
                            <div class="text-muted" style="font-size: 11px;">2 minutes ago</div>
                        </a>
                        <a href="#" class="dropdown-item py-2 px-3 border-bottom">
                            <div class="fw-medium small">Monthly revenue target reached</div>
                            <div class="text-muted" style="font-size: 11px;">1 hour ago</div>
                        </a>
                        <a href="#" class="dropdown-item py-2 px-3">
                            <div class="fw-medium small">3 new team members joined</div>
                            <div class="text-muted" style="font-size: 11px;">Yesterday</div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- User Profile Dropdown -->
            <div class="dropdown">
                <button type="button" class="btn-avatar" data-bs-toggle="dropdown" aria-expanded="false"
                    aria-label="User Profile Menu">
                    <div class="avatar-circle" title="{{ auth()->user()->name ?? '' }}">
                        <img src="{{ auth()->user()?->avatar ? asset('storage/' . auth()->user()->avatar) : asset('img/noprofil.png') }}"
                            alt="Avatar" width="34" height="34">
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end custom-dropdown">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-semibold small">{{ auth()->user()->name ?? '' }}</div>
                        <div class="text-muted" style="font-size: 12px;">{{ auth()->user()->email ?? '' }}</div>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('dashboard.show') }}"><i
                                class="fa-solid fa-user fa-fw me-2"></i>My Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('dashboard.edit') }}"><i
                                class="fa-solid fa-user-pen fa-fw me-2"></i>Change User</a></li>
                    <!-- Quick mobile-only shortcuts for hidden topbar items -->
                    <li class="d-sm-none">
                        <hr class="dropdown-divider" />
                    </li>
                    <li>
                        <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal"
                            data-bs-target="#signOutModal">
                            <i class="fa-solid fa-right-from-bracket fa-fw me-2"></i>Sign Out
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- ======================== APP SHELL ======================== -->
    <div class="app-shell" id="appShell">
        <!-- Mobile Sidebar Backdrop -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- ======================== SIDEBAR ======================== -->
        <aside class="sidebar" id="sidebar" aria-label="Sidebar Navigation">
            <div class="sidebar-scroll">

                <div class="sidebar-section">
                    <div class="sidebar-heading">Menu Umum</div>
                    <ul class="nav-list">
                        <li>
                            <a href="{{ route('dashboard.index') }}"
                                class="nav-link-item {{ request()->routeIs('dashboard.*') ? 'active' : '' }}"
                                data-nav="Dashboard">
                                <i class="fa-solid fa-gauge-high"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalog.index') }}"
                                class="nav-link-item {{ request()->routeIs('catalog.*') ? 'active' : '' }}"
                                data-nav="Katalog Buku">
                                <i class="fa-solid fa-book-open"></i>
                                <span>Katalog Buku</span>
                            </a>
                        </li>
                    </ul>
                </div>

                @if (auth()->user()?->role === 'Anggota')
                    <div class="sidebar-section">
                        <div class="sidebar-heading">Layanan Anggota</div>
                        <ul class="nav-list">
                            <li>
                                <a href="{{ route('member.borrowings.index') }}"
                                    class="nav-link-item {{ request()->routeIs('member.borrowings.*') ? 'active' : '' }}"
                                    data-nav="Peminjaman Saya">
                                    <i class="fa-solid fa-book-reader"></i>
                                    <span>Peminjaman Saya</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('member.reservations.index') }}"
                                    class="nav-link-item {{ request()->routeIs('member.reservations.*') ? 'active' : '' }}"
                                    data-nav="Reservasi Saya">
                                    <i class="fa-solid fa-bookmark"></i>
                                    <span>Reservasi Saya</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('member.fines.index') }}"
                                    class="nav-link-item {{ request()->routeIs('member.fines.*') ? 'active' : '' }}"
                                    data-nav="Denda Saya">
                                    <i class="fa-solid fa-money-bill-wave"></i>
                                    <span>Denda Saya</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif

                @if (auth()->user()?->role === 'Admin')
                    <div class="sidebar-section">
                        <div class="sidebar-heading">Administrasi</div>
                        <ul class="nav-list">
                            <li>
                                <a href="{{ route('categories.index') }}"
                                    class="nav-link-item {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                                    data-nav="Kategori">
                                    <i class="fa-solid fa-tags"></i>
                                    <span>Kategori</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('authors.index') }}"
                                    class="nav-link-item {{ request()->routeIs('authors.*') ? 'active' : '' }}"
                                    data-nav="Penulis">
                                    <i class="fa-solid fa-feather-pointed"></i>
                                    <span>Penulis</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('publishers.index') }}"
                                    class="nav-link-item {{ request()->routeIs('publishers.*') ? 'active' : '' }}"
                                    data-nav="Penerbit">
                                    <i class="fa-solid fa-building"></i>
                                    <span>Penerbit</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('books.index') }}"
                                    class="nav-link-item {{ request()->routeIs('books.*') ? 'active' : '' }}"
                                    data-nav="Data Buku">
                                    <i class="fa-solid fa-book"></i>
                                    <span>Data Buku</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('book-copies.index') }}"
                                    class="nav-link-item {{ request()->routeIs('book-copies.*') ? 'active' : '' }}"
                                    data-nav="Eksemplar Buku">
                                    <i class="fa-solid fa-barcode"></i>
                                    <span>Eksemplar Buku</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('members.index') }}"
                                    class="nav-link-item {{ request()->routeIs('members.*') ? 'active' : '' }}"
                                    data-nav="Anggota">
                                    <i class="fa-solid fa-id-card"></i>
                                    <span>Anggota</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('borrowings.index') }}"
                                    class="nav-link-item {{ request()->routeIs('borrowings.*') ? 'active' : '' }}"
                                    data-nav="Peminjaman">
                                    <i class="fa-solid fa-hand-holding-hand"></i>
                                    <span>Peminjaman</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('reservations.index') }}"
                                    class="nav-link-item {{ request()->routeIs('reservations.*') ? 'active' : '' }}"
                                    data-nav="Reservasi">
                                    <i class="fa-solid fa-calendar-check"></i>
                                    <span>Reservasi</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('fines.index') }}"
                                    class="nav-link-item {{ request()->routeIs('fines.*') ? 'active' : '' }}"
                                    data-nav="Denda">
                                    <i class="fa-solid fa-money-bill-wave"></i>
                                    <span>Denda</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('reviews.index') }}"
                                    class="nav-link-item {{ request()->routeIs('reviews.*') ? 'active' : '' }}"
                                    data-nav="Moderasi Ulasan">
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                    <span>Moderasi Ulasan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('reports.inventory') }}"
                                    class="nav-link-item {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                                    data-nav="Laporan">
                                    <i class="fa-solid fa-chart-column"></i>
                                    <span>Laporan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.index') }}"
                                    class="nav-link-item {{ request()->routeIs('user.*') ? 'active' : '' }}"
                                    data-nav="User">
                                    <i class="fa-solid fa-user"></i>
                                    <span>User</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('setting.index') }}"
                                    class="nav-link-item {{ request()->routeIs('setting.*') ? 'active' : '' }}"
                                    data-nav="Setting">
                                    <i class="fa-solid fa-gear"></i>
                                    <span>Setting</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif

            </div>
        </aside>

        <!-- ======================== MAIN CONTENT ======================== -->
        <main class="main-content" id="mainContent">

            {{ $slot }}

            <!-- Footer -->
            <footer class="app-footer">
                <div>{{ $setting->copyright ?? '© 2026 NiceDash. All rights reserved.' }}</div>
            </footer>
        </main>

    </div>

    <!-- ======================== MODAL KONFIRMASI SIGN OUT ======================== -->
    <div class="modal fade custom-modal" id="signOutModal" tabindex="-1" aria-labelledby="signOutModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger" id="signOutModalLabel">Konfirmasi Sign Out</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0 small text-secondary">
                        Apakah Anda yakin ingin keluar dari akun ini?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border rounded-3 px-3"
                        data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-cancel">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================== MODAL DETAIL GLOBAL ======================== -->
    <div class="modal fade custom-modal" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" id="detailModalDialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="detailModalLabel">Detail Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="detailContent">
                    <div class="text-center py-4 text-muted small">
                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                        Memuat data...
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger border rounded-3 px-3"
                        data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================== MODAL KONFIRMASI HAPUS GLOBAL ======================== -->
    <div class="modal fade custom-modal" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="deleteForm" method="post">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-0 small text-secondary" id="deleteModalMessage">
                            Apakah Anda yakin ingin menghapus data?
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border rounded-3 px-3"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-cancel">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Hapus</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @stack('modals')

    <!-- jQuery (Required for DataTables) -->
    <script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}"></script>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- DataTables + Bootstrap 5 JS -->
    <script src="{{ asset('vendor/datatables/js/dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.bootstrap5.min.js') }}"></script>

    <!-- Chart.js -->
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>

    <!-- Parsley.js -->
    <script src="{{ asset('vendor/parsley/parsley.min.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('vendor/select2/js/select2.min.js') }}"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        $('.form').parsley({
            errorClass: 'is-invalid text-red',
            successClass: 'is-valid',
            errorsWrapper: '<span class="invalid-feedback"></span>',
            errorTemplate: '<span></span>',
            trigger: 'change'
        });

        $('#upload').on('change', function(event) {
            $('#preview').attr('src', URL.createObjectURL(event.target.files[0]));
        })

        $('#upload-2').on('change', function(event) {
            $('#preview-2').attr('src', URL.createObjectURL(event.target.files[0]));
        })

        $('.select2-default').select2({
            theme: 'bootstrap-5',
            width: "100%",
        })

        $('#switchUserSelect').on('change', function() {
            $('#switchUserForm').submit();
        })

        const flashSuccess = @json(session('success'));
        if (flashSuccess) {
            Swal.fire({
                title: "Mantap",
                text: flashSuccess,
                icon: "success",
                timer: 1500,
                timerProgressBar: true
            });
        }

        const flashError = @json(session('error'));
        if (flashError) {
            Swal.fire({
                title: "Waduh...",
                text: flashError,
                icon: "error"
            });
        }

        const detailModalSizeClasses = [
            'modal-sm',
            'modal-lg',
            'modal-xl',
            'modal-fullscreen',
            'modal-fullscreen-sm-down',
            'modal-fullscreen-md-down',
            'modal-fullscreen-lg-down',
            'modal-fullscreen-xl-down',
            'modal-fullscreen-xxl-down',
        ];
        let detailModalRequest = null;

        $(document).on('click', '.btn-action-detail', function() {
            const button = $(this);
            const url = button.data('url');
            const title = button.data('title') || 'Detail Data';
            const size = button.data('size');

            const dialog = $('#detailModalDialog');
            dialog.removeClass(detailModalSizeClasses.join(' '));

            if (!size) {
                dialog.addClass('modal-lg');
            } else if (size !== 'md' && size !== 'default') {
                const sizeClass = String(size).startsWith('modal-') ? size : `modal-${size}`;
                dialog.addClass(sizeClass);
            }

            $('#detailModalLabel').text(title);
            $('#detailContent').html(
                '<div class="text-center py-4 text-muted small">' +
                '<div class="spinner-border spinner-border-sm me-2" role="status"></div>' +
                'Memuat data...' +
                '</div>'
            );

            if (detailModalRequest) {
                detailModalRequest.abort();
            }

            detailModalRequest = $.get(url)
                .done(function(response) {
                    $('#detailContent').html(response);
                })
                .fail(function(xhr, status) {
                    if (status === 'abort') {
                        return;
                    }

                    $('#detailContent').html(
                        '<div class="alert alert-danger mb-0 small">Gagal memuat detail data.</div>'
                    );
                });
        });

        $(document).on('click', '.btn-action-delete', function() {
            const button = $(this);
            const title = button.data('title') || 'Konfirmasi Hapus';
            const message = button.data('message') || 'Apakah Anda yakin ingin menghapus data?';

            $('#deleteModalLabel').text(title);
            $('#deleteModalMessage').text(message);
            $('#deleteForm').attr('action', button.data('url'));
        });
    </script>

    @stack('scripts')
</body>

</html>
