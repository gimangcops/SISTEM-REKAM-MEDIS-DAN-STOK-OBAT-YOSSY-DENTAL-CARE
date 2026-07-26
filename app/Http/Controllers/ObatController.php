<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(): View
    {
        $obats = Obat::all();

        return view('obat.index', compact('obats'));
    }

    // ==========================
    // CREATE
    // ==========================
    public function store(Request $request)
    {
        Obat::create([
            'kode'                => $request->kode,
            'nama'                => $request->nama,
            'jenis'               => $request->jenis,
            'golongan'            => $request->golongan,
            'satuan'              => $request->satuan,
            'stok'                => $request->stok,
            'lokasi_penyimpanan'  => $request->lokasi_penyimpanan,
            'harga_jual'          => $request->harga_jual,
            'data_lain'           => $request->data_lain,
            'catatan'             => $request->catatan,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    // ==========================
    // UPDATE
    // ==========================
    public function update(Request $request, $id)
    {
        $obat = Obat::findOrFail($id);

        $obat->update([
            'kode'                => $request->kode,
            'nama'                => $request->nama,
            'jenis'               => $request->jenis,
            'golongan'            => $request->golongan,
            'satuan'              => $request->satuan,
            'stok'                => $request->stok,
            'lokasi_penyimpanan'  => $request->lokasi_penyimpanan,
            'harga_jual'          => $request->harga_jual,
            'data_lain'           => $request->data_lain,
            'catatan'             => $request->catatan,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil diubah.');
    }

    // ==========================
    // DELETE
    // ==========================
    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);

        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}
