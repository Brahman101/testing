<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Dokter;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pasien = Pasien::with('dokter')->get();
        return view('pasien.index', compact('pasien'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dokter = Dokter::all();
        return view('pasien.create', compact('dokter'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'nama'          => 'required',
            'no_telp'       => 'required',
            'alamat'        => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'dokter_id'     => 'required|exists:dokter,id',
        ]);

        Pasien::create($request->all());
        return redirect()->route('pasien.index')
                         ->with('success', 'Pasien berhasil ditambahkan!');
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
    public function edit(Pasien $pasien)
    {
        $dokter = Dokter::all();
        return view('pasien.edit', compact('pasien', 'dokter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pasien $pasien)
    {
            $request->validate([
                'nama'          => 'required',
                'no_telp'       => 'required',
                'alamat'        => 'required',
                'jenis_kelamin' => 'required',
                'tanggal_lahir' => 'required|date',
                'dokter_id'     => 'required|exists:dokter,id',
            ]);

            $pasien->update($request->all());
            return redirect()->route('pasien.index')
                            ->with('success', 'Pasien berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('pasien.index')
                         ->with('success', 'Pasien berhasil dihapus!');
    }
}
