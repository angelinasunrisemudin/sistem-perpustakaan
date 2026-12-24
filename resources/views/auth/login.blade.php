<x-guest>
    <x-slot:title>{{ $title }}</x-slot>

    <main class="auth-page">
        <div class="auth-card">
            <!-- Left Visual Branding Panel (Desktop) -->
            <section class="auth-visual d-none d-lg-flex flex-column justify-content-between" aria-hidden="true">
                <div class="auth-visual-top">
                    <a href="{{ route('login') }}" class="auth-brand-light">
                        <img src="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('img/logo.png') }}"
                            alt="Logo {{ $setting->app_name ?? 'NiceDash' }}" class="brand-logo" />
                        <span>{{ $setting->app_name ?? 'NiceDash' }}</span>
                    </a>
                </div>

                <div class="auth-visual-content">
                    <span class="auth-pill">
                        <i class="fa-solid fa-chart-line me-2"></i>Analytics Dashboard
                    </span>
                    <h2 class="auth-visual-title">Pantau Performa Bisnis Anda dalam Satu Tempat</h2>
                    <p class="auth-visual-desc">
                        Akses laporan penjualan, statistik kunjungan real-time, dan manajemen pengguna dengan tampilan
                        modern dan cepat.
                    </p>

                    <!-- Mini Highlight Stats -->
                    <div class="auth-stat-grid">
                        <div class="auth-stat-item">
                            <div class="auth-stat-icon">
                                <i class="fa-solid fa-arrow-trend-up"></i>
                            </div>
                            <div>
                                <div class="auth-stat-value">$395.7k</div>
                                <div class="auth-stat-label">Total Revenue</div>
                            </div>
                        </div>
                        <div class="auth-stat-item">
                            <div class="auth-stat-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div>
                                <div class="auth-stat-value">48.2k</div>
                                <div class="auth-stat-label">Active Visitors</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="auth-visual-footer">
                    {{ $setting->copyright ?? 'NiceDash Analytics Suite' }}
                </div>
            </section>

            <!-- Right Login Form Panel -->
            <section class="auth-form-panel">
                <!-- Mobile Brand -->
                <div class="d-flex d-lg-none align-items-center gap-2 mb-4">
                    <img src="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('img/logo.png') }}"
                        alt="Logo {{ $setting->app_name ?? 'NiceDash' }}" class="brand-logo" />
                    <span class="brand-name">{{ $setting->app_name ?? 'NiceDash' }}</span>
                </div>

                <div class="mb-4">
                    <h1 class="auth-heading">Masuk ke Akun</h1>
                    <p class="auth-subheading">Masukkan email dan kata sandi Anda untuk melanjutkan ke dashboard.</p>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger small py-2 mb-3" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success small py-2 mb-3" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <form id="loginForm" action="{{ route('login.authenticate') }}" method="post">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label auth-label">Email</label>
                        <div class="auth-input-wrap">
                            <i class="fa-regular fa-envelope auth-input-icon"></i>
                            <input type="email"
                                class="form-control auth-input @error('email') is-invalid @enderror" id="loginEmail"
                                name="email" value="{{ old('email', request()->cookie('remember_email')) }}"
                                placeholder="cameron@nicedash.io" autocomplete="email" required autofocus />
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label auth-label">Kata Sandi</label>
                        <div class="auth-input-wrap">
                            <i class="fa-solid fa-lock auth-input-icon"></i>
                            <input type="password"
                                class="form-control auth-input auth-input-password @error('password') is-invalid @enderror"
                                id="loginPassword" name="password" value="{{ request()->cookie('remember_password') }}"
                                placeholder="Masukkan kata sandi" autocomplete="current-password" required />
                            <button type="button" class="password-toggle-btn" id="togglePasswordBtn"
                                aria-label="Tampilkan atau sembunyikan kata sandi" title="Tampilkan kata sandi">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="form-check mb-4">
                        <input class="form-check-input auth-checkbox" type="checkbox" id="rememberMe" name="remember"
                            value="1" @checked(old('remember') || request()->cookie('remember_email')) />
                        <label class="form-check-label small text-secondary" for="rememberMe">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-brand w-100 justify-content-center auth-submit-btn"
                        id="loginSubmitBtn">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Masuk</span>
                    </button>
                </form>
            </section>
        </div>
    </main>

    @push('scripts')
        <script>
            $(function() {
                $('#togglePasswordBtn').on('mousedown', function(e) {
                    e.preventDefault();
                });

                $('#togglePasswordBtn').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const input = $('#loginPassword');
                    const icon = $(this).find('i');

                    if (input.attr('type') === 'password') {
                        input.attr('type', 'text');
                        icon.removeClass('fa-eye').addClass('fa-eye-slash');
                        $(this).attr('title', 'Sembunyikan kata sandi');
                    } else {
                        input.attr('type', 'password');
                        icon.removeClass('fa-eye-slash').addClass('fa-eye');
                        $(this).attr('title', 'Tampilkan kata sandi');
                    }
                });
            });
        </script>
    @endpush
</x-guest>
