<?php

namespace App\Http\Controllers;

use App\Models\JenisFasilitas;
use Illuminate\Http\Request;

class JenisFasilitasController extends Controller
{
    public function index()
    {
        $data = JenisFasilitas::orderBy('nama', 'asc')->get();
        return view('jenis_fasilitas.index', compact('data'));
    }

    public function create()
    {
        return view('jenis_fasilitas.create');
    }

    public function store(Request $request)
    {
        JenisFasilitas::create([
            'nama' => $request->nama
        ]);

        return redirect()->route('jenis-fasilitas.index')
            ->with('success', 'Berhasil ditambah');
    }

    public function edit($id)
    {
        $jenis = JenisFasilitas::findOrFail($id);
        return view('jenis_fasilitas.edit', compact('jenis'));
    }

    public function update(Request $request, $id)
    {
        $jenis = JenisFasilitas::findOrFail($id);

        $jenis->update([
            'nama' => $request->nama
        ]);

        return redirect()->route('jenis-fasilitas.index')
            ->with('success', 'Berhasil diupdate');
    }

    public function destroy($id)
    {
        JenisFasilitas::destroy($id);

        return redirect()->route('jenis-fasilitas.index')
            ->with('success', 'Berhasil dihapus');
    }
}
