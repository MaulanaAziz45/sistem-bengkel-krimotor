<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    /**
     * Menampilkan semua data sparepart.
     */
    public function index()
    {
        $search = request('search');

        $sparepart = Sparepart::query()
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('kategori', 'like', '%' . $search . '%');
            })
            ->orderBy('nama')
            ->get();

        return view('sparepart.index', compact('sparepart', 'search'));
    }

    /**
     * Menampilkan form tambah sparepart.
     */
    public function create()
    {
        return view('sparepart.create');
    }

    /**
     * Menyimpan data sparepart.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:100',
            'kategori'  => 'required|string|max:100',
            'stok'      => 'required|integer|min:0',
            'harga'     => 'required|numeric|min:0',
        ]);

        Sparepart::create([
            'nama'      => $request->nama,
            'kategori'  => $request->kategori,
            'stok'      => $request->stok,
            'harga'     => $request->harga,
        ]);

        return redirect()->route('sparepart.index')
                         ->with('success', 'Data sparepart berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail sparepart.
     */
    public function show(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);

        return view('sparepart.show', compact('sparepart'));
    }

    /**
     * Menampilkan form edit sparepart.
     */
    public function edit(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);

        return view('sparepart.edit', compact('sparepart'));
    }

    /**
     * Mengupdate data sparepart.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama'      => 'required|string|max:100',
            'kategori'  => 'required|string|max:100',
            'stok'      => 'required|integer|min:0',
            'harga'     => 'required|numeric|min:0',
        ]);

        $sparepart = Sparepart::findOrFail($id);

        $sparepart->update([
            'nama'      => $request->nama,
            'kategori'  => $request->kategori,
            'stok'      => $request->stok,
            'harga'     => $request->harga,
        ]);

        return redirect()->route('sparepart.index')
                         ->with('success', 'Data sparepart berhasil diperbarui.');
    }

    /**
     * Menghapus data sparepart.
     */
    public function destroy(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);

        $sparepart->delete();

        return redirect()->route('sparepart.index')
                         ->with('success', 'Data sparepart berhasil dihapus.');
    }
}