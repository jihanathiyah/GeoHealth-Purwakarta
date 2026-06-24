@extends('adminlte::page')

@section('title', 'Jenis Fasilitas')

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

        /* =======================
            GLOBAL BACKGROUND
        ======================= */
        body {
            background: #fff0f5 !important;
            font-family: "Segoe UI", sans-serif;
            color: #bc4c68;
        }

        .content-wrapper,
        .content {
            background: #fff0f5 !important;
        }

        /* =======================
            HEADER
        ======================= */
        .content-header h1 {
            color: #bc4c68 !important;
            font-weight: bold;
        }

        /* =======================
            CARD
        ======================= */
        .card {
            background: #ffe4ec !important;
            border-radius: 18px !important;
            border: none !important;
            box-shadow: 0 8px 25px rgba(255, 105, 135, 0.15) !important;
        }

        /* =======================
            TABLE STYLE
        ======================= */
        .table {
            background: white !important;
            border-radius: 12px !important;
            overflow: hidden;
        }

        .table th {
            white-space: nowrap;
            text-align: center;
        }

        .table td {
            vertical-align: middle;
            text-align: center;
        }

        .table thead {
            background: linear-gradient(90deg, #e2b9c3, #ffc2d1) !important;
            color: #5a1e2d !important;
        }

        .table tbody tr:hover {
            background: #fff0f5 !important;
        }

        /* =======================
            BUTTON
        ======================= */
        .btn-primary {
            background: #ff4d6d !important;
            border: none !important;
        }

        .btn-warning {
            background: #ffb3c6 !important;
            border: none !important;
            color: #5a1e2d !important;
        }

        .btn-danger {
            background: #ff6f91 !important;
            border: none !important;
        }

        /* =======================
            BADGE
        ======================= */
        .badge {
            background: #ffb3c6 !important;
            color: #5a1e2d !important;
            border-radius: 8px;
        }

        /* =======================
            SIDEBAR
        ======================= */
        .main-sidebar {
            background: linear-gradient(180deg, #e2b9c3, #ffc2d1) !important;
        }

        .main-header {
            background: linear-gradient(90deg, #e2b9c3, #ffc2d1) !important;
            border: none !important;
        }

        .nav-sidebar .nav-link {
            color: #5a1e2d !important;
            font-weight: 500;
        }

        .nav-sidebar .nav-link:hover {
            background: #ff6f91 !important;
            color: white !important;
            border-radius: 8px;
        }

        .nav-sidebar .nav-link.active {
            background: #bc4c68 !important;
            color: white !important;
            border-radius: 10px;
        }

        .nav-sidebar .nav-header {
            color: #5a1e2d !important;
            font-weight: 600 !important;
            opacity: 1 !important;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
    </style>
@stop

@section('content_header')
    <h1>Jenis Fasilitas</h1>
@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('jenis-fasilitas.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Jenis
    </a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Jenis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>
                                <a href="{{ route('jenis-fasilitas.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('jenis-fasilitas.destroy', $item->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

@stop
