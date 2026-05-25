<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($dokter_id)
    {
        $dokter = Dokter::findOrFail($dokter_id);
        return view('pasien.create', compact('dokter'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $dokter_id)
    {
        Pasien::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'jk' => $request->jk,
            'is_bpjs' => $request->is_bpjs,
            'usia' => $request->usia,
            'dokter_id' => $dokter_id,
        ]);

        return redirect("/dokter/$dokter_id");
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // $pasien = Pasien::with('rekammedis')->findOrFail($id);
        
        // return view('pasien.show'. compact('pasien'));
        $pasien = Pasien::findOrFail($id);
        return view('pasien.show', compact('pasien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $p = Pasien::findOrFail($id);
        return view('pasien.edit', compact('p'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $p = Pasien::findOrFail($id);
        $p->update($request->all());

        return redirect("/dokter/" . $p->dokter_id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $p = Pasien::findOrFail($id);
        $dokter_id = $p->dokter_id;
        $p->delete();

        return redirect("/dokter/$dokter_id");
    }
}
