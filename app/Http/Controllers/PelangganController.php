<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Servis;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Menampilkan semua data pelanggan.
     */
    public function index()
    {
        $pelanggan = Pelanggan::with([
            'servis' => function ($query) {
                $query->with(['kendaraan', 'mekanik', 'detailServis.sparepart'])
                    ->orderByDesc('tanggal')
                    ->orderByDesc('idServis');
            },
        ])->get();

        return view('pelanggan.index', compact('pelanggan'));
    }

    /**
     * Menampilkan form tambah pelanggan.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Menyimpan data pelanggan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'noHP' => 'required|string|max:255',
            'jenis_kerusakan' => 'required|string|max:255',
            'yang_diperbaiki' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
        ]);

        Pelanggan::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'noHP' => $request->noHP,
            'jenis_kerusakan' => $request->jenis_kerusakan,
            'yang_diperbaiki' => $request->yang_diperbaiki,
            'harga' => $request->harga,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pelanggan.
     */
    public function show($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $riwayatServis = $pelanggan->servis()
            ->with(['kendaraan', 'mekanik', 'detailServis.sparepart'])
            ->orderByDesc('tanggal')
            ->orderByDesc('idServis')
            ->get();

        $servisTerbaru = $riwayatServis->first();

        return view('pelanggan.show', compact('pelanggan', 'servisTerbaru', 'riwayatServis'));
    }

    /**
     * Menampilkan form edit pelanggan.
     */
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Mengupdate data pelanggan.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'noHP' => 'required|string|max:255',
            'jenis_kerusakan' => 'required|string|max:255',
            'yang_diperbaiki' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'noHP' => $request->noHP,
            'jenis_kerusakan' => $request->jenis_kerusakan,
            'yang_diperbaiki' => $request->yang_diperbaiki,
            'harga' => $request->harga,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diubah.');
    }

    /**
     * Menghapus data pelanggan.
     */
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}