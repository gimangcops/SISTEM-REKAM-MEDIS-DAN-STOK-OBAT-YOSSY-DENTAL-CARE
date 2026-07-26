<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AdministratorController extends Controller
{
    public function index(): View
    {
        $administrators = User::where('role', 'Administrator')->get();
        return view('administrator.index', ['administrators' => $administrators]);
    }

    public function store(Request $request)
    {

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
            'role'          => $request->role,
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

        return redirect()->route('administrator.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Upload foto baru jika ada
        if ($request->hasFile('foto_profile')) {

            // Hapus foto lama (kecuali foto default)
            if (
                $user->foto_profile &&
                $user->foto_profile != 'foto_profile_default.jpeg' &&
                File::exists(public_path('img/foto_profile/' . $user->foto_profile))
            ) {
                File::delete(public_path('img/foto_profile/' . $user->foto_profile));
            }

            $file = $request->file('foto_profile');
            $namaFoto = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('img/foto_profile'), $namaFoto);

            $user->foto_profile = $namaFoto;
        }

        $user->no_id = $request->no_id;
        $user->username = $request->username;
        $user->nik = $request->nik;
        $user->nama = $request->nama;
        $user->role = $request->role;
        $user->status = $request->status;
        $user->tempat_lahir = $request->tempat_lahir;
        $user->tgl_lahir = $request->tgl_lahir;
        $user->jenis_kelamin = $request->jenis_kelamin;
        $user->no_hp = $request->no_hp;
        $user->email = $request->email;
        $user->alamat = $request->alamat;
        $user->catatan = $request->catatan;

        // Password hanya diganti jika diisi
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('administrator.index')
            ->with('success', 'Data administrator berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Hapus foto jika bukan foto default
        if (
            $user->foto_profile &&
            $user->foto_profile != 'foto_profile_default.jpeg' &&
            File::exists(public_path('img/foto_profile/' . $user->foto_profile))
        ) {
            File::delete(public_path('img/foto_profile/' . $user->foto_profile));
        }

        $user->delete();

        return redirect()->route('administrator.index')
            ->with('success', 'Data administrator berhasil dihapus.');
    }
}
