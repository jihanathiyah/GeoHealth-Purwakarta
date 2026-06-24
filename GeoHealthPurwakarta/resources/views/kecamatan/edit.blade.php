@extends('adminlte::page')

@section('title', 'Edit Kecamatan')
@section('css')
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

        .card {
            background: #ffe4ec !important;
            border-radius: 18px !important;
            border: none !important;
            box-shadow: 0 8px 25px rgba(255, 105, 135, 0.12) !important;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #ffd1dc;
        }

        .btn-warning {
            background: #ff6f91 !important;
            border: none !important;
            color: white !important;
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
    <h1>Edit Kecamatan</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">

            <form action="{{ route('kecamatan.update', $kecamatan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Kecamatan</label>
                    <input type="text" name="nama" value="{{ $kecamatan->nama }}" class="form-control" required>
                </div>

                <button class="btn btn-warning mt-3">
                    Update
                </button>
            </form>

        </div>
    </div>
@stop
