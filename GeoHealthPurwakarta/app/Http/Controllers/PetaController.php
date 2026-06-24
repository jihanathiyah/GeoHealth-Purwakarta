<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;

class PetaController extends Controller
{
    public function index()
    {
        $fasilitas = Fasilitas::with([
            'jenis',
            'kecamatan'
        ])->get();

        return view('peta.index', compact('fasilitas'));
    }
}
