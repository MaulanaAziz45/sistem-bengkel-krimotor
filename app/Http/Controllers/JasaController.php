<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use Illuminate\Http\Request;

class JasaController extends Controller
{
    /**
     * Menampilkan semua data jasa
     */
    public function index()
    {
        $jasas = Jasa::latest()->get();

        return view('jasa.index', compact('jasas'));
    }

    /**
     * Form tambah jasa
     */
    public function create()
    {
        return view('jasa.create');
    }

    /**
     * Simpan jasa baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:jasas,kode',
            'nama_jasa' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'keterangan' => 'nullable',
        ]);

        Jasa::create([
            'kode' => $request->kode,
            'nama_jasa' => $request->nama_jasa,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jasa.index')
            ->with('success', 'Data jasa berhasil ditambahkan.');
    }

    /**
     * Detail jasa
     */
    public function show(Jasa $jasa)
    {
        return view('jasa.show', compact('jasa'));
    }

    /**
     * Form edit
     */
    public function edit(Jasa $jasa)
    {
        return view('jasa.edit', compact('jasa'));
    }

    /**
     * Update jasa
     */
    public function update(Request $request, Jasa $jasa)
    {
        $request->validate([
            'kode' => 'required|unique:jasas,kode,' . $jasa->id,
            'nama_jasa' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'keterangan' => 'nullable',
        ]);

        $jasa->update([
            'kode' => $request->kode,
            'nama_jasa' => $request->nama_jasa,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jasa.index')
            ->with('success', 'Data jasa berhasil diubah.');
    }

    /**
     * Hapus jasa
     */
    public function destroy(Jasa $jasa)
    {
        $jasa->delete();

        return redirect()->route('jasa.index')
            ->with('success', 'Data jasa berhasil dihapus.');
    }
}