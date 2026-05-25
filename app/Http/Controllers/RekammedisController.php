<?php

namespace App\Http\Controllers;

use App\Models\Rekammedis;
use App\Models\Pasien;
use Illuminate\Http\Request;

class RekammedisController extends Controller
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
    public function create($pasien_id)
    {
        $pasien = Pasien::findOrFail($pasien_id);
        return view('rm.create', compact('pasien'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $pasien_id)
    {
        Rekammedis::create([
            'keluhan' => $request->keluhan,
            'diagnosa' => $request->diagnosa,
            'pasien_id' => $pasien_id,
        ]);
        
        return redirect("/pasien/$pasien_id");
    }

    /**
     * Display the specified resource.
     */
    public function show(Rekammedis $rekammedis)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $rm = Rekammedis::findOrFail($id);
        return view('rm.edit', compact('rm'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $rm = Rekammedis::findOrFail($id);
        $rm->update($request->all());
        return redirect("/pasien/" . $rm->pasien_id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $rm = Rekammedis::findOrFail($id);
        $pasien_id = $rm->pasien_id;
        $rm->delete();

        return redirect("/pasien/$pasien_id");
    }
}
