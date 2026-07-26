<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = User::find(session('id_current'));

        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan.');
        }

        // Default menggunakan foto lama
        $namaFoto = $user->foto_profile;

        // Jika user memilih foto baru
        if ($request->hasFile('foto_profile')) {

            // Hapus foto lama jika ada
            if (
                $user->foto_profile &&
                file_exists(public_path('img/foto_profile/' . $user->foto_profile))
            ) {
                unlink(public_path('img/foto_profile/' . $user->foto_profile));
            }

            // Upload foto baru
            $file = $request->file('foto_profile');
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img/foto_profile'), $namaFoto);
        }

        $user->update([
            'username'       => $request->username,
            'nik'            => $request->nik,
            'nama'           => $request->nama,
            'tempat_lahir'   => $request->tempat_lahir,
            'tgl_lahir'      => $request->tgl_lahir,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'no_hp'          => $request->no_hp,
            'email'          => $request->email,
            'alamat'         => $request->alamat,
            'catatan'        => $request->catatan,
            'foto_profile'   => $namaFoto,
        ]);

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // Update session jika nama/foto berubah
        session([
            'nama_current' => $user->nama,
            'fotoprofile_current' => $namaFoto,
        ]);

        return redirect()->back()->with('success', 'Profile berhasil diperbarui.');
    }
}
