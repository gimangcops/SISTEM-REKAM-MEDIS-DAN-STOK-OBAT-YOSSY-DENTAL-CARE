<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class StaffadministrasiController extends Controller
{
    public function index(): View
    {
        $staffadministrasis = User::where('role', 'Staff Administrasi')->get();

        return view('staffadministrasi.index', compact('staffadministrasis'));
    }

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
            'role'          => 'Staff Administrasi',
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
            ->route('staffadministrasi.index')
            ->with('success', 'Data Staff Administrasi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        if ($request->hasFile('foto_profile')) {

            if (
                $staff->foto_profile &&
                $staff->foto_profile != 'foto_profile_default.jpeg' &&
                File::exists(public_path('img/foto_profile/' . $staff->foto_profile))
            ) {
                File::delete(public_path('img/foto_profile/' . $staff->foto_profile));
            }

            $file = $request->file('foto_profile');

            $namaFoto = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('img/foto_profile'), $namaFoto);

            $staff->foto_profile = $namaFoto;
        }

        $staff->no_id = $request->no_id;
        $staff->username = $request->username;
        $staff->nik = $request->nik;
        $staff->nama = $request->nama;
        $staff->role = 'Staff Administrasi';
        $staff->status = $request->status;
        $staff->tempat_lahir = $request->tempat_lahir;
        $staff->tgl_lahir = $request->tgl_lahir;
        $staff->jenis_kelamin = $request->jenis_kelamin;
        $staff->no_hp = $request->no_hp;
        $staff->email = $request->email;
        $staff->alamat = $request->alamat;
        $staff->catatan = $request->catatan;

        if ($request->filled('password')) {
            $staff->password = Hash::make($request->password);
        }

        $staff->save();

        return redirect()
            ->route('staffadministrasi.index')
            ->with('success', 'Data Staff Administrasi berhasil diubah.');
    }

    public function destroy($id)
    {
        $staff = User::findOrFail($id);

        if (
            $staff->foto_profile &&
            $staff->foto_profile != 'foto_profile_default.jpeg' &&
            File::exists(public_path('img/foto_profile/' . $staff->foto_profile))
        ) {
            File::delete(public_path('img/foto_profile/' . $staff->foto_profile));
        }

        $staff->delete();

        return redirect()
            ->route('staffadministrasi.index')
            ->with('success', 'Data Staff Administrasi berhasil dihapus.');
    }
}
