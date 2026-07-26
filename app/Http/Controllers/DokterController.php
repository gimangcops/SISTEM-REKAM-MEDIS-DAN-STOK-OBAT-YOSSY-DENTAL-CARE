<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DokterController extends Controller
{
    public function index(): View
    {
        $dokters = User::where('role', 'Dokter')->get();

        return view('dokter.index', compact('dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_id'          => 'required',
            'username'       => 'required|unique:users,username',
            'password'       => 'required|min:6',
            'nik'            => 'required|unique:users,nik',
            'nama'           => 'required',
            'status'         => 'required',
            'foto_profile'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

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
            'role'          => 'Dokter',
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
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $dokter = User::findOrFail($id);

        if ($request->hasFile('foto_profile')) {

            if (
                $dokter->foto_profile &&
                $dokter->foto_profile != 'foto_profile_default.jpeg' &&
                File::exists(public_path('img/foto_profile/' . $dokter->foto_profile))
            ) {
                File::delete(public_path('img/foto_profile/' . $dokter->foto_profile));
            }

            $file = $request->file('foto_profile');

            $namaFoto = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('img/foto_profile'), $namaFoto);

            $dokter->foto_profile = $namaFoto;
        }

        $dokter->no_id = $request->no_id;
        $dokter->username = $request->username;
        $dokter->nik = $request->nik;
        $dokter->nama = $request->nama;
        $dokter->role = 'Dokter';
        $dokter->status = $request->status;
        $dokter->tempat_lahir = $request->tempat_lahir;
        $dokter->tgl_lahir = $request->tgl_lahir;
        $dokter->jenis_kelamin = $request->jenis_kelamin;
        $dokter->no_hp = $request->no_hp;
        $dokter->email = $request->email;
        $dokter->alamat = $request->alamat;
        $dokter->catatan = $request->catatan;

        if ($request->filled('password')) {
            $dokter->password = Hash::make($request->password);
        }

        $dokter->save();

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dokter = User::findOrFail($id);

        if (
            $dokter->foto_profile &&
            $dokter->foto_profile != 'foto_profile_default.jpeg' &&
            File::exists(public_path('img/foto_profile/' . $dokter->foto_profile))
        ) {
            File::delete(public_path('img/foto_profile/' . $dokter->foto_profile));
        }

        $dokter->delete();

        return redirect()
            ->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}
