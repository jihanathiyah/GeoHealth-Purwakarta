@extends('adminlte::page')

@section('title', 'Statistik GeoHealth')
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

        .chart-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }

        .chart-card {
            background: #ffe4ec;
            border-radius: 18px;
            padding: 15px;
            box-shadow: 0 8px 25px rgba(255, 105, 135, 0.12);
        }

        /* PIE diperkecil */
        #pieChart {
            max-width: 320px !important;
            margin: auto;
        }

        #barChart {
            height: 300px !important;
        }
    </style>

@stop

@section('content_header')
    <h1>Statistik Fasilitas Kesehatan</h1>
@stop

@section('content')
    <div class="row g-3 justify-content-center">
        <div class="col-md-3">
            <div class="card stat-card">
                <h2>{{ $rumahSakit }}</h2>
                <p>Rumah Sakit</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card">
                <h2>{{ $puskesmas }}</h2>
                <p>Puskesmas</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card">
                <h2>{{ $klinik }}</h2>
                <p>Klinik</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card">
                <h2>{{ $apotek }}</h2>
                <p>Apotek</p>
            </div>
        </div>

    </div>

    {{-- BAR CHART --}}
    <div class="row g-3 justify-content-center">
    <div class="col-md-4">
        <div class="card p-3 h-100">
                <h5>Bar Chart Fasilitas</h5>
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <div class="col-md-4">
        <div class="card p-3 h-100">
                <h5>Bar Chart Per Kecamatan</h5>
                <canvas id="kecamatanChart"></canvas>
            </div>
        </div>

        {{-- PIE CHART --}}
        <div class="col-md-4">
        <div class="card p-3 h-100">
                <h5>Pie Chart Distribusi</h5>
                <canvas id="pieChart"></canvas>
            </div>
        </div>

    </div>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const labels = ['Rumah Sakit', 'Puskesmas', 'Klinik', 'Apotek'];

        const data = [
            {{ $rumahSakit }},
            {{ $puskesmas }},
            {{ $klinik }},
            {{ $apotek }}
        ];

        // BAR CHART
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Fasilitas',
                    data: data,
                    backgroundColor: '#ff6f91'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // PIE CHART
        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: [
                        '#ff4d6d',
                        '#ff6f91',
                        '#bc4c68',
                        '#ffa3b1'
                    ]
                }]
            }
        });

        const kecamatanLabels = {!! json_encode($kecamatanData->pluck('nama')) !!};
        const kecamatanValues = {!! json_encode($kecamatanData->pluck('fasilitas_count')) !!};

        new Chart(document.getElementById('kecamatanChart'), {
            type: 'bar',
            data: {
                labels: kecamatanLabels,
                datasets: [{
                    label: 'Jumlah Fasilitas',
                    data: kecamatanValues,
                    backgroundColor: '#ff6f91'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

@stop
