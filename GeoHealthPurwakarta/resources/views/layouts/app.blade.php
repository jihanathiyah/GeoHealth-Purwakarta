<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GeoHealth Purwakarta</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Leaflet --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        body {
            background: #fce7f3;
        }
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #fce7f3;
            border-right: 1px solid #fce7f3;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #f5a9cf;
            padding: 25px;
        }
        .menu {
            padding: 10px;
        }
        .menu a {
            display: block;
            text-decoration: none;
            color: #444;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 8px;
        }
        .menu a:hover {
            background: #fce7f3;
            color: #f5a9cf;
        }
        .menu .active {
            background: #f5a9cf;
            color: white;
        }
        .content {
            margin-left: 260px;
        }
        .navbar-custom {
            background: white;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid #fce7f3;
        }
        .page {
            padding: 30px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            ❤️ GeoHealth
        </div>
        <div class="menu">
            <a href="/dashboard" class="active">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>
            <a href="#">
                <i class="bi bi-hospital"></i>
                Fasilitas
            </a>

            <a href="#">
                <i class="bi bi-map"></i>
                Kecamatan
            </a>

            <a href="#">
                <i class="bi bi-bar-chart"></i>
                Statistik
            </a>

            <a href="#">
                <i class="bi bi-people"></i>
                Pengguna
            </a>
        </div>
    </div>
    <div class="content">
        <div class="navbar-custom">
            <h5>Dashboard</h5>
            <div>
                {{ Auth::user()->name }}
            </div>
        </div>
        <div class="page">
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([-6.5569, 107.4430], 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);
        
    </script>
</body>
</html>
