<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use Illuminate\Http\Request;

class KecamatanController extends Controller
{
    public function index()
    {
        $data = Kecamatan::orderBy('nama', 'asc')->get();
        return view('kecamatan.index', compact('data'));
    }

    public function create()
    {
        return view('kecamatan.create');
    }

    public function store(Request $request)
    {
        Kecamatan::create([
            'nama' => $request->nama
        ]);

        return redirect()->route('kecamatan.index')
            ->with('success', 'Berhasil ditambah');
    }

    public function edit($id)
    {
        $kecamatan = Kecamatan::findOrFail($id);
        return view('kecamatan.edit', compact('kecamatan'));
    }

    public function update(Request $request, $id)
    {
        $kecamatan = Kecamatan::findOrFail($id);

        $kecamatan->update([
            'nama' => $request->nama
        ]);

        return redirect()->route('kecamatan.index')
            ->with('success', 'Berhasil diupdate');
    }

    public function destroy($id)
    {
        Kecamatan::destroy($id);

        return redirect()->route('kecamatan.index')
            ->with('success', 'Berhasil dihapus');
    }
}
