@extends('adminlte::page')

@section('title', 'Peta Persebaran')
@section('content_header')
    <h1>Peta Persebaran Fasilitas</h1>
@stop

@section('content')
    {{-- CHECKBOX FILTER --}}
    <div class="mb-2">
        <label><input type="checkbox" id="rs" checked> Rumah Sakit</label>
        <label><input type="checkbox" id="puskesmas" checked> Puskesmas</label>
        <label><input type="checkbox" id="klinik" checked> Klinik</label>
        <label><input type="checkbox" id="apotek" checked> Apotek</label>
    </div>

    <div class="card">
        <div class="card-body">
            <div id="map" style="height:700px;"></div>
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
    </style>

@stop

@section('js')
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css" />
    <script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        /* =====================
            INIT MAP
        ===================== */
        var map = L.map('map').setView([-6.5568, 107.4432], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        /* =====================
           LAYER GROUP
        ===================== */
        var layerRS = L.layerGroup().addTo(map);
        var layerPuskesmas = L.layerGroup().addTo(map);
        var layerKlinik = L.layerGroup().addTo(map);
        var layerApotek = L.layerGroup().addTo(map);

        /* =====================
           LEGEND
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

        /* =====================
           DATA
        ===================== */
        var fasilitas = @json($fasilitas ?? []);

        /* =====================
           MARKER 
        ===================== */
        var bounds = [];

        for (var i = 0; i < fasilitas.length; i++) {

            var item = fasilitas[i];

            if (item.latitude && item.longitude) {

                var marker = L.marker([
                    parseFloat(item.latitude),
                    parseFloat(item.longitude)
                ]);

                var jenisNama = item.jenis ? item.jenis.nama : '-';
                var kecNama = item.kecamatan ? item.kecamatan.nama : '-';

                var foto = item.foto ? '/uploads/fasilitas/' + item.foto : null;

                marker.bindPopup(
                    "<div style='width:220px'>" +

                    (foto ?
                        "<img src='" + foto +
                        "' style='width:100%;height:120px;object-fit:cover;border-radius:8px;margin-bottom:8px;'>" :
                        ""
                    ) +

                    "<b>" + item.nama + "</b><br>" +
                    "Jenis: " + jenisNama + "<br>" +
                    "Kecamatan: " + kecNama +

                    "</div>"
                );

                var bounds = [];

                for (var i = 0; i < fasilitas.length; i++) {

                    var item = fasilitas[i];

                    if (item.latitude && item.longitude) {

                        var iconColor;

                        if (item.jenis_id == 1) {
                            iconColor = 'red';
                        } else if (item.jenis_id == 2) {
                            iconColor = 'green';
                        } else if (item.jenis_id == 3) {
                            iconColor = 'blue';
                        } else {
                            iconColor = 'violet';
                        }

                        var icon = L.icon({
                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-' +
                                iconColor + '.png',
                            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41]
                        });

                        var marker = L.marker([
                            parseFloat(item.latitude),
                            parseFloat(item.longitude)
                        ], {
                            icon: icon
                        });

                        var jenisNama = item.jenis ? item.jenis.nama : '-';
                        var kecNama = item.kecamatan ? item.kecamatan.nama : '-';
                        var foto = item.foto ? '/uploads/fasilitas/' + item.foto : null;

                        marker.bindPopup(
                            "<div style='width:220px'>" +
                            (foto ? "<img src='" + foto +
                                "' style='width:100%;height:120px;object-fit:cover;border-radius:8px;margin-bottom:8px;'>" :
                                "") +
                            "<b>" + item.nama + "</b><br>" +
                            "Jenis: " + jenisNama + "<br>" +
                            "Kecamatan: " + kecNama + "<br><br>" +

                            "📍 Alamat:<br>" +
                            (item.alamat ?? '-') + "<br><br>" +

                            "📞 Telepon:<br>" +
                            (item.telepon ?? '-') +

                            "</div>"
                        );

                        if (item.jenis_id == 1) {
                            marker.addTo(layerRS);
                        } else if (item.jenis_id == 2) {
                            marker.addTo(layerPuskesmas);
                        } else if (item.jenis_id == 3) {
                            marker.addTo(layerKlinik);
                        } else {
                            marker.addTo(layerApotek);
                        }

                        bounds.push([item.latitude, item.longitude]);
                    }
                }

                bounds.push([item.latitude, item.longitude]);
            }
        }

        /* =====================
           AUTO FIT MAP
        ===================== */
        if (bounds.length > 0) {
            map.fitBounds(bounds);
        }

        /* =====================
           CHECKBOX FIX
        ===================== */
        document.getElementById('rs').addEventListener('change', function(e) {
            e.target.checked ? map.addLayer(layerRS) : map.removeLayer(layerRS);
        });

        document.getElementById('puskesmas').addEventListener('change', function(e) {
            e.target.checked ? map.addLayer(layerPuskesmas) : map.removeLayer(layerPuskesmas);
        });

        document.getElementById('klinik').addEventListener('change', function(e) {
            e.target.checked ? map.addLayer(layerKlinik) : map.removeLayer(layerKlinik);
        });

        document.getElementById('apotek').addEventListener('change', function(e) {
            e.target.checked ? map.addLayer(layerApotek) : map.removeLayer(layerApotek);
        });
    </script>

@stop
