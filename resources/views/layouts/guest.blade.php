<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description"
        content="{{ $setting->description ?? 'Halaman masuk NiceDash Analytics Dashboard untuk mengakses laporan dan manajemen data bisnis Anda.' }}" />
    <meta name="keywords"
        content="{{ $setting->keywords ?? 'NiceDash, login, masuk, autentikasi, dashboard, admin panel' }}" />
    <meta name="author" content="{{ $setting->app_name ?? 'NiceDash' }}" />
    <title>{{ $setting->app_name ?? 'NiceDash' }} — {{ $title ?? 'Masuk' }}</title>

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

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" />
</head>

<body class="auth-body">
    {{ $slot }}

    <!-- jQuery -->
    <script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}"></script>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    @stack('scripts')
</body>

</html>
