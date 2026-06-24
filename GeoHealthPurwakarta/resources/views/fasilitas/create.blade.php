@extends('adminlte::page')

@section('title', 'Tambah Fasilitas')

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

        body {
            background: #fff0f5 !important;
            font-family: "Segoe UI", sans-serif;
            color: #bc4c68;
        }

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

        .card {
            background: #ffe4ec !important;
            border-radius: 18px !important;
            border: none !important;
            box-shadow: 0 8px 25px rgba(255, 105, 135, 0.12) !important;
        }

        .content-header h1 {
            color: #bc4c68;
            font-weight: bold;
        }

        .btn-warning {
            background: #ff6f91 !important;
            border: none !important;
            color: white !important;
        }

        /* MAP FIX FULL */
        #map {
            height: 500px !important;
            width: 100% !important;
            border-radius: 12px;
        }

        input[readonly] {
            background-color: #ffffff !important;
            color: #000 !important;
            opacity: 1 !important;
        }

        input.form-control {
            background-color: #ffffff;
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

@section('content_header')
    <h1>Tambah Fasilitas</h1>
@stop

@section('content')

    <form action="{{ route('fasilitas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card">
            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                        <label>Nama Fasilitas</label>
                        <input type="text" name="nama" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label>Jenis Fasilitas</label>
                        <select name="jenis_id" class="form-control">
                            @foreach ($jenis as $j)
                                <option value="{{ $j->id }}">{{ $j->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Kecamatan</label>
                        <select name="kecamatan_id" class="form-control">
                            @foreach ($kecamatan as $k)
                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Telepon</label>
                        <input type="text" name="telepon" class="form-control">
                    </div>
                </div>

                <div class="mt-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control"></textarea>
                </div>

                <div class="mt-3">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control">
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label>Latitude</label>
                        <input id="latitude" name="latitude" class="form-control" readonly>
                    </div>

                    <div class="col-md-6">
                        <label>Longitude</label>
                        <input id="longitude" name="longitude" class="form-control" readonly>
                    </div>
                </div>

                <div class="mt-4">
                    <label><b>Pilih Lokasi pada Peta</b></label>
                    <div id="map"></div>
                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-warning px-5">
                        Save Data
                    </button>
                </div>

            </div>
        </div>

    </form>

@stop

@section('js')
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        let map = L.map('map').setView([-6.5568, 107.4432], 13);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19
        }).addTo(map);

        let marker;

        map.on('click', function(e) {

            let lat = e.latlng.lat;
            let lng = e.latlng.lng;

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            if (marker) {
                map.removeLayer(marker);
            }

            marker = L.marker([lat, lng]).addTo(map);
        });
    </script>
@stop
