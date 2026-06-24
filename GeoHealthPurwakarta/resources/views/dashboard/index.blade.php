@extends('adminlte::page')

@section('title', 'GeoHealth')

@section('content_header')
    <div class="header-title">
        <h1>GeoHealth</h1>
        <h5>Pemetaan Akses Pelayanan Kesehatan di Kabupaten Purwakarta</h5>
    </div>
@stop

@section('content')

    <div class="container-fluid">

        {{-- ================= CARD STAT ================= --}}
        <div class="row justify-content-center g-3">

            <div class="col-md-2 flex-grow-1">
                <div class="card stat-card d-flex align-items-center flex-row gap-3">
                    <img src="{{ asset('img/rs.png') }}" width="70">
                    <div>
                        <h2>{{ $rumahSakit }}</h2>
                        <p>Rumah Sakit</p>
                    </div>
                </div>
            </div>

            <div class="col-md-2 flex-grow-1">
                <div class="card stat-card d-flex align-items-center flex-row gap-3">
                    <img src="{{ asset('img/puskesmas.png') }}" width="70">
                    <div>
                        <h2>{{ $puskesmas }}</h2>
                        <p>Puskesmas</p>
                    </div>
                </div>
            </div>

            <div class="col-md-2 flex-grow-1">
                <div class="card stat-card d-flex align-items-center flex-row gap-3">
                    <img src="{{ asset('img/apotek.png') }}" width="70">
                    <div>
                        <h2>{{ $apotek }}</h2>
                        <p>Apotek</p>
                    </div>
                </div>
            </div>

            <div class="col-md-2 flex-grow-1">
                <div class="card stat-card d-flex align-items-center flex-row gap-3">
                    <img src="{{ asset('img/klinik.png') }}" width="70">
                    <div>
                        <h2>{{ $klinik }}</h2>
                        <p>Klinik</p>
                    </div>
                </div>
            </div>

            <div class="col-md-2 flex-grow-1">
                <div class="card stat-card d-flex align-items-center flex-row gap-3">
                    <img src="{{ asset('img/total.png') }}" width="70">
                    <div>
                        <h2>{{ $total }}</h2>
                        <p>Total</p>
                    </div>
                </div>
            </div>

        </div>


        {{-- ================= MAP SECTION ================= --}}
        <div class="row mt-4">

            <div class="col-12">
                <div class="card map-card">

                    <div class="card-header">
                        <b>Peta Persebaran Fasilitas</b>
                    </div>

                    <div class="card-body">

                        <div class="checkbox-row mb-2">
                            <label><input type="checkbox" checked> Rumah Sakit</label>
                            <label><input type="checkbox" checked> Puskesmas</label>
                            <label><input type="checkbox" checked> Klinik</label>
                            <label><input type="checkbox" checked> Apotek</label>
                        </div>

                        <div id="map"></div>

                    </div>
                </div>
            </div>

        </div>

    </div>

@stop

@section('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        .main-sidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            height: 100vh !important;
            overflow-y: auto !important;
        }

        .content-wrapper {
            margin-left: 250px !important;
        }

        .main-sidebar .brand-link {
            background: #bc4c68 !important;
            /* pink gelap biar kontras */
            color: #ffffff !important;
            font-weight: bold;
            font-size: 18px;
        }

        /* =======================
                               GLOBAL BACKGROUND
                            ======================= */
        body {
            background: #fff0f5 !important;
            font-family: "Segoe UI", sans-serif;
            color: #bc4c68;
        }

        /* =======================
            HEADER
        ======================= */
        .content-header h1,
        .header-title h1 {
            color: #bc4c68;
            font-weight: bold;
        }

        /* =======================
            STAT CARD
        ======================= */
        .stat-card {
            background: #ffe4ec;
            border-radius: 18px;
            padding: 20px;
            text-align: center;
            color: #bc4c68;
            border: none;
            box-shadow: 0 8px 25px rgba(255, 105, 135, 0.15);
        }

        .stat-card h2 {
            color: #bc4c68;
            font-weight: bold;
        }

        /* =======================
            CARD UMUM
        ======================= */
        .card {
            background: #ffe4ec !important;
            border-radius: 18px !important;
            border: none !important;
            box-shadow: 0 8px 25px rgba(255, 105, 135, 0.12) !important;
        }

        /* =======================
            MAP CARD
        ======================= */
        .map-card {
            border-radius: 18px;
            overflow: hidden;
        }

        /* LEAFLET MAP FIX (PENTING) */
        #map {
            height: 600px !important;
            width: 100% !important;
            border-radius: 12px;
        }

        /* =======================
            CHECKBOX
        ======================= */
        .checkbox-row,
        input[type="checkbox"] {
            accent-color: #bc4c68;
        }

        .checkbox-row label {
            margin-right: 15px;
            color: #bc4c68;
        }

        /* =======================
            SIDEBAR FIX
        ======================= */
        .main-sidebar {
            background: linear-gradient(180deg, #e2b9c3, #ffc2d1) !important;
        }

        .main-header {
            background: linear-gradient(90deg, #e2b9c3, #ffc2d1) !important;
            border: none !important;
        }

        /* SIDEBAR TEXT COLOR */
        .main-sidebar,
        .main-sidebar .nav-link,
        .main-sidebar .nav-header {
            color: #5a1e2d !important;
        }

        /* MENU ITEM NORMAL */
        .nav-sidebar .nav-link {
            color: #5a1e2d !important;
            font-weight: 500;
        }

        /* HOVER */
        .nav-sidebar .nav-link:hover {
            background: #ff6f91 !important;
            color: white !important;
            border-radius: 8px;
        }

        /* ACTIVE MENU */
        .nav-sidebar .nav-link.active {
            background: #bc4c68 !important;
            color: white !important;
            border-radius: 10px;
        }

        /* BUTTON */
        .btn-primary {
            background: #ff4d6d !important;
            border: none !important;
        }

        /* =========================
            HEADER MENU (MASTER DATA / WEB GIS)
        ========================= */
        .nav-sidebar .nav-header {
            color: #5a1e2d !important;
            /* sama seperti menu item */
            font-weight: 600 !important;
            opacity: 1 !important;
            /* ini yang bikin sebelumnya pucat */
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .stat-card {
            background: #ffe4ec;
            border-radius: 18px;
            padding: 18px;
            height: 120px;
            /* 🔥 BIKIN SAMA TINGGI */
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        /* 🔥 GAMBAR SAMA SEMUA UKURAN */
        .stat-card img {
            width: 75px;
            height: 75px;
            object-fit: contain;
            /* biar gak gepeng */
        }

        /* TEKS RAPI */
        .stat-card h2 {
            margin: 0;
            font-size: 26px;
            font-weight: bold;
            color: #b84b64;
        }

        .stat-card p {
            margin: 0;
            font-size: 14px;
            color: #b84b64;
        }
    </style>

@stop

@section('js')
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        var map = L.map('map').setView([-6.5568, 107.4432], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: ''
        }).addTo(map);

        const fasilitas = @json($semuaFasilitas);

        var redIcon = L.icon({
            iconUrl: "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png",
            shadowUrl: "https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png",
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        });

        var greenIcon = L.icon({
            iconUrl: "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png",
            shadowUrl: "https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png",
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        });

        var blueIcon = L.icon({
            iconUrl: "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png",
            shadowUrl: "https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png",
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        });

        var purpleIcon = L.icon({
            iconUrl: "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-violet.png",
            shadowUrl: "https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png",
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        });

        fasilitas.forEach(function(item) {

            if (!item.latitude || !item.longitude) return;

            let icon = purpleIcon;

            if (item.jenis_id == 1) icon = redIcon;
            else if (item.jenis_id == 2) icon = greenIcon;
            else if (item.jenis_id == 3) icon = blueIcon;

            L.marker([item.latitude, item.longitude], {
                    icon: icon
                })
                .addTo(map)
                .bindPopup(`
        <b>${item.nama}</b><br>
        ${item.jenis?.nama ?? ''}<br>
        ${item.kecamatan?.nama ?? ''}
    `);

        });

        /* =====================
           LEGEND (FIX SAFE)
        ===================== */
        var legend = L.control({
            position: 'bottomright'
        });

        legend.onAdd = function() {
            var div = L.DomUtil.create('div', 'info legend');

            div.innerHTML =
                '<div style="background:white;padding:10px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,.2);font-size:14px;">' +
                '<b>Legenda</b><br>' +
                '🔴 Rumah Sakit<br>' +
                '🟢 Puskesmas<br>' +
                '🔵 Klinik<br>' +
                '🟣 Apotek<br>' +
                '</div>';

            return div;
        };

        legend.addTo(map);
    </script>

@stop
