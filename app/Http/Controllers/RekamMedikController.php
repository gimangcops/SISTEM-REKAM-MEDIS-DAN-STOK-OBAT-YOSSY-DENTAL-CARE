<?php

namespace App\Http\Controllers;

use App\Models\RekamMedik;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekamMedikController extends Controller
{
    public function index(): View
    {
        $rekammediks = RekamMedik::with([
            'pasien',
            'dokter',
            'asistendokter1',
            'asistendokter2'
        ])->get();

        $pasiens = Pasien::all();

        $dokters = User::where('role', 'Dokter')->get();

        $asistens = User::where('role', 'Asisten Dokter')->get();

        return view('rekammedik.index', compact(
            'rekammediks',
            'pasiens',
            'dokters',
            'asistens'
        ));
    }

    public function store(Request $request)
    {
        $namaFile = null;

        if ($request->hasFile('upload_odontogram')) {

            $file = $request->file('upload_odontogram');

            $namaFile = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('img/odontogram'), $namaFile);
        }

        RekamMedik::create([

            'no_file'               => $request->no_file,
            'golongan_darah'        => $request->golongan_darah,
            'tekanan_darah'         => $request->tekanan_darah,
            'ket_tekanan_darah'     => $request->ket_tekanan_darah,

            'is_penyakit_jantung'   => $request->has('is_penyakit_jantung'),
            'is_diabetes'           => $request->has('is_diabetes'),
            'is_haemophilia'        => $request->has('is_haemophilia'),
            'is_hepatitis'          => $request->has('is_hepatitis'),
            'is_penyakit_lain'      => $request->has('is_penyakit_lain'),
            'ket_penyakit_lain'     => $request->ket_penyakit_lain,

            'is_alergi_obat'        => $request->has('is_alergi_obat'),
            'ket_alergi_obat'       => $request->ket_alergi_obat,

            'is_alergi_makanan'     => $request->has('is_alergi_makanan'),
            'ket_alergi_makanan'    => $request->ket_alergi_makanan,

            'odontogram'            => $request->odontogram,
            'upload_odontogram'     => $namaFile,

            'catatan'               => $request->catatan,

            'pasien_id'             => $request->pasien_id,
            'dokter_id'             => $request->dokter_id,
            'asistendokter1_id'     => $request->asistendokter1_id,
            'asistendokter2_id'     => $request->asistendokter2_id,

            'remark'                => 'Not Yet',

        ]);

        return redirect()
            ->route('rekammedik.index')
            ->with('success', 'Rekam Medik berhasil ditambahkan.');
    }

    public function show(RekamMedik $rekamMedik)
    {
        //
    }

    public function edit(RekamMedik $rekamMedik)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $rekam = RekamMedik::findOrFail($id);

        $namaFile = $rekam->upload_odontogram;

        if ($request->hasFile('upload_odontogram')) {

            if (
                $rekam->upload_odontogram &&
                file_exists(public_path('img/odontogram/' . $rekam->upload_odontogram))
            ) {

                unlink(public_path('img/odontogram/' . $rekam->upload_odontogram));
            }

            $file = $request->file('upload_odontogram');

            $namaFile = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('img/odontogram'), $namaFile);
        }

        $rekam->update([

            'no_file'               => $request->no_file,
            'golongan_darah'        => $request->golongan_darah,
            'tekanan_darah'         => $request->tekanan_darah,
            'ket_tekanan_darah'     => $request->ket_tekanan_darah,

            'is_penyakit_jantung'   => $request->has('is_penyakit_jantung'),
            'is_diabetes'           => $request->has('is_diabetes'),
            'is_haemophilia'        => $request->has('is_haemophilia'),
            'is_hepatitis'          => $request->has('is_hepatitis'),
            'is_penyakit_lain'      => $request->has('is_penyakit_lain'),
            'ket_penyakit_lain'     => $request->ket_penyakit_lain,

            'is_alergi_obat'        => $request->has('is_alergi_obat'),
            'ket_alergi_obat'       => $request->ket_alergi_obat,

            'is_alergi_makanan'     => $request->has('is_alergi_makanan'),
            'ket_alergi_makanan'    => $request->ket_alergi_makanan,

            'odontogram'            => $request->odontogram,
            'upload_odontogram'     => $namaFile,

            'catatan'               => $request->catatan,

            'pasien_id'             => $request->pasien_id,
            'dokter_id'             => $request->dokter_id,
            'asistendokter1_id'     => $request->asistendokter1_id,
            'asistendokter2_id'     => $request->asistendokter2_id,
            'remark' => $request->remark,

        ]);

        return redirect()
            ->route('rekammedik.index')
            ->with('success', 'Rekam Medik berhasil diubah.');
    }

    public function destroy($id)
    {
        $rekam = RekamMedik::findOrFail($id);

        if (
            $rekam->upload_odontogram &&
            file_exists(public_path('img/odontogram/' . $rekam->upload_odontogram))
        ) {

            unlink(public_path('img/odontogram/' . $rekam->upload_odontogram));
        }

        $rekam->delete();

        return redirect()
            ->route('rekammedik.index')
            ->with('success', 'Rekam Medik berhasil dihapus.');
    }
}
