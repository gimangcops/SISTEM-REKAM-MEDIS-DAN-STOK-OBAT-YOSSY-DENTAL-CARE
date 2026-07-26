<?php

namespace App\Http\Controllers;

use App\Models\RekamMedik;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignTimmedisController extends Controller
{
    public function index(): View
    {
        $rekammediks = RekamMedik::with(['pasien', 'dokter', 'asistendokter1', 'asistendokter2'])->get();
        return view('assigntimmedis.index', ['rekammediks' => $rekammediks]);
    }
}
