<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use Illuminate\Http\Request;

class ServisController extends Controller
{
    /**
     * Menampilkan semua data servis.
     */
    public function index()
    {
        $servis = Servis::with(['kendaraan', 'mekanik'])->get();

        return view('servis.index', compact('servis'));
    }

    /**
     * Menampilkan form tambah servis.
     */
    public function create()
    {
        $kendaraan = Kendaraan::all();
        $mekanik = Mekanik::all();

        return view('servis.create', compact('kendaraan', 'mekanik'));
    }

    /**
     * Menyimpan data servis.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idKendaraan' => 'required|exists:kendaraan,idKendaraan',
            'idMekanik'   => 'required|exists:mekanik,idMekanik',
            'tanggal'     => 'required|date',
            'keluhan'     => 'required|string',
            'biayaJasa'   => 'required|numeric|min:0',
            'totalBiaya'  => 'required|numeric|min:0',
        ]);

        Servis::create([
            'idKendaraan' => $request->idKendaraan,
            'idMekanik'   => $request->idMekanik,
            'tanggal'     => $request->tanggal,
            'keluhan'     => $request->keluhan,
            'biayaJasa'   => $request->biayaJasa,
            'totalBiaya'  => $request->totalBiaya,
        ]);

        return redirect()->route('servis.index')
            ->with('success', 'Data servis berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail servis.
     */
    public function show(string $id)
    {
        $servis = Servis::with(['kendaraan', 'mekanik'])->findOrFail($id);

        return view('servis.show', compact('servis'));
    }

    /**
     * Menampilkan form edit servis.
     */
    public function edit(string $id)
    {
        $servis = Servis::findOrFail($id);
        $kendaraan = Kendaraan::all();
        $mekanik = Mekanik::all();

        return view('servis.edit', compact('servis', 'kendaraan', 'mekanik'));
    }

    /**
     * Mengupdate data servis.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'idKendaraan' => 'required|exists:kendaraan,idKendaraan',
            'idMekanik'   => 'required|exists:mekanik,idMekanik',
            'tanggal'     => 'required|date',
            'keluhan'     => 'required|string',
            'biayaJasa'   => 'required|numeric|min:0',
            'totalBiaya'  => 'required|numeric|min:0',
        ]);

        $servis = Servis::findOrFail($id);

        $servis->update([
            'idKendaraan' => $request->idKendaraan,
            'idMekanik'   => $request->idMekanik,
            'tanggal'     => $request->tanggal,
            'keluhan'     => $request->keluhan,
            'biayaJasa'   => $request->biayaJasa,
            'totalBiaya'  => $request->totalBiaya,
        ]);

        return redirect()->route('servis.index')
            ->with('success', 'Data servis berhasil diperbarui.');
    }

    /**
     * Menghapus data servis.
     */
    public function destroy(string $id)
    {
        $servis = Servis::findOrFail($id);

        $servis->delete();

        return redirect()->route('servis.index')
            ->with('success', 'Data servis berhasil dihapus.');
    }
}