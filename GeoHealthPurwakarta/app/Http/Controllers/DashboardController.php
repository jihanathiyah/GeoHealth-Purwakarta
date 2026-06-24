<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kecamatan;

class DashboardController extends Controller
{
    public function index()
    {
        $rumahSakit = Fasilitas::whereHas('jenis', fn($q) => $q->where('nama', 'Rumah Sakit'))->count();
        $puskesmas = Fasilitas::whereHas('jenis', fn($q) => $q->where('nama', 'Puskesmas'))->count();
        $klinik = Fasilitas::whereHas('jenis', fn($q) => $q->where('nama', 'Klinik'))->count();
        $apotek = Fasilitas::whereHas('jenis', fn($q) => $q->where('nama', 'Apotek'))->count();

        $total = Fasilitas::count();

        $fasilitas = Fasilitas::with([
            'jenis',
            'kecamatan'
        ])->latest()->take(10)->get();

        $semuaFasilitas = Fasilitas::with([
            'jenis',
            'kecamatan'
        ])->get();

        $chartKecamatan = Kecamatan::withCount('fasilitas')->get();

        $namaKecamatan = $chartKecamatan->pluck('nama');
        $totalKecamatan = $chartKecamatan->pluck('fasilitas_count');

        return view('dashboard.index', compact(
            'rumahSakit',
            'puskesmas',
            'klinik',
            'apotek',
            'total',
            'fasilitas',
            'semuaFasilitas',
            'chartKecamatan',
            'namaKecamatan',
            'totalKecamatan'
        ));
    }
}
