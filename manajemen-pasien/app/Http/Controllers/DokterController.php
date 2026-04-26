<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;

class DokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dokter = Dokter::all();
        return view ('dokter.index', compact('dokter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('dokter.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'nama'         => 'required',
            'spesialisasi' => 'required',
            'no_telp'      => 'required',
            'email'        => 'required|email|unique:dokter',
        ]);

        Dokter::create($request->all());
        return redirect()->route('dokter.index')
                         ->with('success', 'Dokter berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokter $dokter)
    {
        return view('dokter.edit', compact('dokter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokter $dokter)
    {
         $request->validate([
            'nama'         => 'required',
            'spesialisasi' => 'required',
            'no_telp'      => 'required',
            'email'        => 'required|email|unique:dokter,email,' . $dokter->id,
        ]);

        $dokter->update($request->all());
        return redirect()->route('dokter.index')
                         ->with('success', 'Data dokter berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dokter $dokter)
    {
        $dokter->delete();
        return redirect()->route('dokter.index')
                         ->with('success', 'Dokter berhasil dihapus!');
    }
}
