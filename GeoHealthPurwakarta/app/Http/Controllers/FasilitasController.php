<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\JenisFasilitas;
use App\Models\Kecamatan;
use Illuminate\Http\Request;

class FasilitasController extends Controller
{

    public function index()
    {
        $fasilitas = Fasilitas::with(['jenis', 'kecamatan'])->latest()->get();

        return view('fasilitas.index', compact('fasilitas'));
    }
    public function create()
    {
        $jenis = JenisFasilitas::all();
        $kecamatan = Kecamatan::orderBy('nama', 'asc')->get();

        return view('fasilitas.create', compact(
            'jenis',
            'kecamatan'
        ));
    }

    public function store(Request $request)
    {
        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = time() . '.' . $request->foto->extension();
            $request->foto->move(
                public_path('uploads/fasilitas'),
                $foto
            );
        }

        Fasilitas::create([
            'nama' => $request->nama,
            'jenis_id' => $request->jenis_id,
            'kecamatan_id' => $request->kecamatan_id,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'foto' => $foto
        ]);

        return redirect()
            ->route('fasilitas.index')
            ->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        $jenis = JenisFasilitas::all();

        $kecamatan = Kecamatan::all();

        return view('fasilitas.edit', compact(
            'fasilitas',
            'jenis',
            'kecamatan'
        ));
    }

    public function update(Request $request, $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        $foto = $fasilitas->foto;

        if ($request->hasFile('foto')) {

            $foto = time() . '.' . $request->foto->extension();

            $request->foto->move(
                public_path('uploads/fasilitas'),
                $foto
            );
        }

        $fasilitas->update([

            'nama' => $request->nama,

            'jenis_id' => $request->jenis_id,

            'kecamatan_id' => $request->kecamatan_id,

            'alamat' => $request->alamat,

            'telepon' => $request->telepon,

            'latitude' => $request->latitude,

            'longitude' => $request->longitude,

            'foto' => $foto

        ]);

        return redirect()
            ->route('fasilitas.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        if (
            $fasilitas->foto &&
            file_exists(
                public_path('uploads/fasilitas/' . $fasilitas->foto)
            )
        ) {

            unlink(
                public_path(
                    'uploads/fasilitas/' . $fasilitas->foto
                )
            );
        }

        $fasilitas->delete();

        return redirect()
            ->route('fasilitas.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
