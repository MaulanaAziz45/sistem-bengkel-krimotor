<?php

namespace App\Http\Controllers;

use App\Models\Mekanik;
use Illuminate\Http\Request;

class MekanikController extends Controller
{
    /**
     * Menampilkan semua data mekanik.
     */
    public function index()
    {
        $mekanik = Mekanik::all();

        return view('mekanik.index', compact('mekanik'));
    }

    /**
     * Menampilkan form tambah mekanik.
     */
    public function create()
    {
        return view('mekanik.create');
    }

    /**
     * Menyimpan data mekanik.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:100',
            'keahlian'  => 'required|string|max:100',
            'noHP'      => 'required|string|max:15',
        ]);

        Mekanik::create([
            'nama'      => $request->nama,
            'keahlian'  => $request->keahlian,
            'noHP'      => $request->noHP,
        ]);

        return redirect()->route('mekanik.index')
                         ->with('success', 'Data mekanik berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail mekanik.
     */
    public function show(string $id)
    {
        $mekanik = Mekanik::findOrFail($id);

        return view('mekanik.show', compact('mekanik'));
    }

    /**
     * Menampilkan form edit mekanik.
     */
    public function edit(string $id)
    {
        $mekanik = Mekanik::findOrFail($id);

        return view('mekanik.edit', compact('mekanik'));
    }

    /**
     * Mengupdate data mekanik.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama'      => 'required|string|max:100',
            'keahlian'  => 'required|string|max:100',
            'noHP'      => 'required|string|max:15',
        ]);

        $mekanik = Mekanik::findOrFail($id);

        $mekanik->update([
            'nama'      => $request->nama,
            'keahlian'  => $request->keahlian,
            'noHP'      => $request->noHP,
        ]);

        return redirect()->route('mekanik.index')
                         ->with('success', 'Data mekanik berhasil diperbarui.');
    }

    /**
     * Menghapus data mekanik.
     */
    public function destroy(string $id)
    {
        $mekanik = Mekanik::findOrFail($id);

        $mekanik->delete();

        return redirect()->route('mekanik.index')
                         ->with('success', 'Data mekanik berhasil dihapus.');
    }
}