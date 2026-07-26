<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasienController extends Controller
{
    public function index(): View
    {
        $pasiens = Pasien::all();
        return view('pasien.index', ['pasiens' => $pasiens]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Pasien $pasien)
    {
        //
    }

    public function edit(Pasien $pasien)
    {
        //
    }

    public function update(Request $request, Pasien $pasien)
    {
        //
    }

    public function destroy(Pasien $pasien)
    {
        //
    }
}
