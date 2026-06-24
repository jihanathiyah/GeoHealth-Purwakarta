@extends('adminlte::page')

@section('title', 'Tambah Jenis Fasilitas')

@section('content_header')
    <h1>Tambah Jenis Fasilitas</h1>
@stop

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

        body {
            background: #fff0f5 !important;
            font-family: "Segoe UI", sans-serif;
            color: #bc4c68;
        }

        .main-sidebar .brand-link {
            background: #bc4c68 !important;
            color: #fff !important;
            font-weight: bold;
            font-size: 18px;
        }

        .main-sidebar {
            background: linear-gradient(180deg, #e2b9c3, #ffc2d1) !important;
        }

        .main-header {
            background: linear-gradient(90deg, #e2b9c3, #ffc2d1) !important;
            border: none !important;
        }

        .content-header h1 {
            color: #bc4c68 !important;
            font-weight: bold;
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

        .btn-primary {
            background: #ff4d6d !important;
            border: none !important;
        }

        .nav-sidebar .nav-link {
            color: #5a1e2d !important;
            font-weight: 500;
        }

        .nav-sidebar .nav-link.active {
            background: #bc4c68 !important;
            color: white !important;
            border-radius: 10px;
        }

        .nav-sidebar .nav-link:hover {
            background: #ff6f91 !important;
            color: white !important;
        }

        .nav-sidebar .nav-header {
            color: #5a1e2d !important;
            font-weight: 600 !important;
            opacity: 1 !important;
        }
    </style>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('jenis-fasilitas.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Jenis Fasilitas</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <button class="btn btn-primary mt-3">Simpan</button>
            </form>
        </div>
    </div>
@stop
