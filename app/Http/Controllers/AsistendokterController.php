<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AsistendokterController extends Controller
{
    public function index(): View
    {
        $asistendokters = User::where('role', 'Asisten Dokter')->get();

        return view('asistendokter.index', compact('asistendokters'));
    }

    // ===========================
    // CRUD ASISTEN DOKTER
    // ===========================

    public function store(Request $request)
    {
        $namaFoto = 'foto_profile_default.jpeg';

        if ($request->hasFile('foto_profile')) {

            $file = $request->file('foto_profile');

            $namaFoto = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('img/foto_profile'), $namaFoto);
        }

        User::create([
            'no_id'         => $request->no_id,
            'username'      => $request->username,
            'password'      => Hash::make($request->password),
            'nik'           => $request->nik,
            'nama'          => $request->nama,
            'role'          => 'Asisten Dokter',
            'status'        => $request->status,
            'tempat_lahir'  => $request->tempat_lahir,
            'tgl_lahir'     => $request->tgl_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp'         => $request->no_hp,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
            'catatan'       => $request->catatan,
            'foto_profile'  => $namaFoto,
        ]);

        return redirect()
            ->route('asistendokter.index')
            ->with('success', 'Data Asisten Dokter berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $asisten = User::findOrFail($id);

        if ($request->hasFile('foto_profile')) {

            if (
                $asisten->foto_profile &&
                $asisten->foto_profile != 'foto_profile_default.jpeg' &&
                File::exists(public_path('img/foto_profile/' . $asisten->foto_profile))
            ) {
                File::delete(public_path('img/foto_profile/' . $asisten->foto_profile));
            }

            $file = $request->file('foto_profile');

            $namaFoto = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('img/foto_profile'), $namaFoto);

            $asisten->foto_profile = $namaFoto;
        }

        $asisten->no_id = $request->no_id;
        $asisten->username = $request->username;
        $asisten->nik = $request->nik;
        $asisten->nama = $request->nama;
        $asisten->role = 'Asisten Dokter';
        $asisten->status = $request->status;
        $asisten->tempat_lahir = $request->tempat_lahir;
        $asisten->tgl_lahir = $request->tgl_lahir;
        $asisten->jenis_kelamin = $request->jenis_kelamin;
        $asisten->no_hp = $request->no_hp;
        $asisten->email = $request->email;
        $asisten->alamat = $request->alamat;
        $asisten->catatan = $request->catatan;

        if ($request->filled('password')) {
            $asisten->password = Hash::make($request->password);
        }

        $asisten->save();

        return redirect()
            ->route('asistendokter.index')
            ->with('success', 'Data Asisten Dokter berhasil diubah.');
    }

    public function destroy($id)
    {
        $asisten = User::findOrFail($id);

        if (
            $asisten->foto_profile &&
            $asisten->foto_profile != 'foto_profile_default.jpeg' &&
            File::exists(public_path('img/foto_profile/' . $asisten->foto_profile))
        ) {
            File::delete(public_path('img/foto_profile/' . $asisten->foto_profile));
        }

        $asisten->delete();

        return redirect()
            ->route('asistendokter.index')
            ->with('success', 'Data Asisten Dokter berhasil dihapus.');
    }

    // ===========================
    // CRUD PASIEN
    // ===========================

    public function registrasiPasien(Request $request)
    {
        Pasien::create([
            'no_reg'         => $request->noreg,
            'tgl_reg'        => $request->tgl,
            'nik'            => $request->nik,
            'nama'           => $request->nama,
            'tempat_lahir'   => $request->tempatLahir,
            'tgl_lahir'      => $request->tanggalLahir,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'no_hp'          => $request->hp,
            'email'          => $request->email,
            'alamat_rumah'   => $request->alamat,
            'telp_rumah'     => $request->telpRumah,
            'pekerjaan'      => $request->pekerjaan,
            'nama_kantor'    => $request->namaKantor,
            'alamat_kantor'  => $request->alamatKantor,
            'telp_kantor'    => $request->telpKantor,
            'catatan'        => $request->catatan,
        ]);

        return redirect()->back()->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function updatePasien(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);

        $pasien->update([
            'no_reg'         => $request->noreg,
            'tgl_reg'        => $request->tgl,
            'nik'            => $request->nik,
            'nama'           => $request->nama,
            'tempat_lahir'   => $request->tempatLahir,
            'tgl_lahir'      => $request->tanggalLahir,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'no_hp'          => $request->hp,
            'email'          => $request->email,
            'alamat_rumah'   => $request->alamat,
            'telp_rumah'     => $request->telpRumah,
            'pekerjaan'      => $request->pekerjaan,
            'nama_kantor'    => $request->namaKantor,
            'alamat_kantor'  => $request->alamatKantor,
            'telp_kantor'    => $request->telpKantor,
            'catatan'        => $request->catatan,
        ]);

        return redirect()->back()->with('success', 'Data pasien berhasil diubah.');
    }

    public function hapusPasien($id)
    {
        Pasien::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Data pasien berhasil dihapus.');
    }
}
