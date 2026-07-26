<?php

namespace App\Http\Controllers;

use App\Models\Penilaianuser;
use Illuminate\Http\Request;

class PenilaianuserController extends Controller
{
    public function index()
    {
        $penilaianusers = Penilaianuser::with('user')->get();
        return view('penilaianuser.index', ['penilaianusers' => $penilaianusers]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Penilaianuser $penilaianuser)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penilaianuser $penilaianuser)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penilaianuser $penilaianuser)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penilaianuser $penilaianuser)
    {
        //
    }
}
