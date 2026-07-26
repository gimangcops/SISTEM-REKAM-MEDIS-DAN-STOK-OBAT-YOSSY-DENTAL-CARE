<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login(): View
    {
        return view('form-login');
    }

    public function prosesLogin(Request $request)
    {
        $validateData = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string']
        ]);

        $current = User::where('username', $validateData['username'])->first();
        if (!$current || !Hash::check($validateData['password'], $current->password)) {
            return back()->with('pesan', "Invalid username or password.\nPlease try again");
        } else {
            $id_current = $current->id;
            $username_current = $current->username;
            $nama_current = $current->nama;
            $role_current = $current->role;
            $fotoprofile_current = $current->foto_profile;
            session(['id_current' => $id_current, 'username_current' => $username_current, 'nama_current' => $nama_current, 'role_current' => $role_current, 'fotoprofile_current' => $fotoprofile_current]);
            return redirect()->route('dashboard');
        }
    }
    public function index()
    {
        return view('dashboard');
    }
}
