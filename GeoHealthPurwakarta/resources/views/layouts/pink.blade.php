<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>

    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">

    <!-- Leaflet (kalau GIS) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
/* =======================
   GLOBAL PASTEL PINK THEME
======================= */

        body {
            background: #fff0f5 !important;
            font-family: "Segoe UI", sans-serif;
        }

        /* SIDEBAR */
        .main-sidebar {
            background: linear-gradient(180deg, #ff8fab, #ffc2d1) !important;
        }

        /* BRAND LOGO */
        .brand-link {
            background: #ff6f91 !important;
            color: white !important;
            font-weight: bold;
        }

        /* CARD */
        .card {
            border-radius: 18px !important;
            border: none !important;
            box-shadow: 0 6px 20px rgba(255, 105, 135, 0.12) !important;
        }

        /* ACTIVE MENU */
        .nav-sidebar .nav-link.active {
            background: #ff4d6d !important;
            color: white !important;
            border-radius: 10px;
        }

        /* HEADER */
        .content-header h1 {
            color: #ff4d6d !important;
            font-weight: bold;
        }
    </style>

    @yield('css')
</head>

<body class="hold-transition sidebar-mini">

    <div class="wrapper">

        {{-- SIDEBAR --}}
        @include('adminlte::partials.sidebar')

        {{-- NAVBAR --}}
        @include('adminlte::partials.navbar')

        {{-- CONTENT --}}
        <div class="content-wrapper p-3">

            @yield('content')

        </div>

    </div>

    <!-- JS -->
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    @yield('js')

</body>

</html>
