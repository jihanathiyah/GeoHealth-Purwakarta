<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fasilitas;
use App\Models\Kecamatan;

class StatistikController extends Controller
{
    public function index()
    {
        $rumahSakit = Fasilitas::where('jenis_id', 1)->count();
        $puskesmas  = Fasilitas::where('jenis_id', 2)->count();
        $klinik     = Fasilitas::where('jenis_id', 3)->count();
        $apotek     = Fasilitas::where('jenis_id', 4)->count();

        $labels = ['Rumah Sakit', 'Puskesmas', 'Klinik', 'Apotek'];

        $data = [$rumahSakit, $puskesmas, $klinik, $apotek];

        $kecamatanData = Kecamatan::withCount('fasilitas')
            ->orderBy('fasilitas_count', 'desc')
            ->get();

        return view('statistik.index', compact(
            'rumahSakit',
            'puskesmas',
            'klinik',
            'apotek',
            'labels',
            'data',
            'kecamatanData'
        ));
    }
}
