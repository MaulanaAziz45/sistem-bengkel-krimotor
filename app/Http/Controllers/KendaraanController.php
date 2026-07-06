<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    /**
     * Menampilkan semua data kendaraan.
     */
    public function index()
    {
        $kendaraan = Kendaraan::with('pelanggan')->get();

        return view('kendaraan.index', compact('kendaraan'));
    }

    /**
     * Menampilkan form tambah kendaraan.
     */
    public function create()
    {
        $pelanggan = Pelanggan::all();

        return view('kendaraan.create', compact('pelanggan'));
    }

    /**
     * Menyimpan data kendaraan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idPelanggan' => 'required|exists:pelanggan,idPelanggan',
            'noPolisi'    => 'required|string|max:20',
            'merk'        => 'required|string|max:100',
            'tipe'        => 'required|string|max:100',
            'tahun'       => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        Kendaraan::create([
            'idPelanggan' => $request->idPelanggan,
            'noPolisi'    => $request->noPolisi,
            'merk'        => $request->merk,
            'tipe'        => $request->tipe,
            'tahun'       => $request->tahun,
        ]);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kendaraan.
     */
    public function show(string $id)
    {
        $kendaraan = Kendaraan::with('pelanggan')->findOrFail($id);

        return view('kendaraan.show', compact('kendaraan'));
    }

    /**
     * Menampilkan form edit kendaraan.
     */
    public function edit(string $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);
        $pelanggan = Pelanggan::all();

        return view('kendaraan.edit', compact('kendaraan', 'pelanggan'));
    }

    /**
     * Mengupdate data kendaraan.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'idPelanggan' => 'required|exists:pelanggan,idPelanggan',
            'noPolisi'    => 'required|string|max:20',
            'merk'        => 'required|string|max:100',
            'tipe'        => 'required|string|max:100',
            'tahun'       => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        $kendaraan = Kendaraan::findOrFail($id);

        $kendaraan->update([
            'idPelanggan' => $request->idPelanggan,
            'noPolisi'    => $request->noPolisi,
            'merk'        => $request->merk,
            'tipe'        => $request->tipe,
            'tahun'       => $request->tahun,
        ]);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    /**
     * Menghapus data kendaraan.
     */
    public function destroy(string $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        $kendaraan->delete();

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }
}