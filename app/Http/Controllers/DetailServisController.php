<?php

namespace App\Http\Controllers;

use App\Models\DetailServis;
use App\Models\Servis;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class DetailServisController extends Controller
{
    /**
     * Menampilkan semua data detail servis.
     */
    public function index()
    {
        $detailServis = DetailServis::with(['servis', 'sparepart'])->get();

        return view('detail_servis.index', compact('detailServis'));
    }

    /**
     * Menampilkan form tambah detail servis.
     */
    public function create()
    {
        $servis = Servis::all();
        $sparepart = Sparepart::all();

        return view('detail_servis.create', compact('servis', 'sparepart'));
    }

    /**
     * Menyimpan data detail servis.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idServis'    => 'required|exists:servis,idServis',
            'idSparepart' => 'required|exists:sparepart,idSparepart',
            'qty'         => 'required|integer|min:1',
            'biayaJasa'   => 'required|numeric|min:0',
            'subtotal'    => 'required|numeric|min:0',
        ]);

        DetailServis::create([
            'idServis'    => $request->idServis,
            'idSparepart' => $request->idSparepart,
            'qty'         => $request->qty,
            'biayaJasa'   => $request->biayaJasa,
            'subtotal'    => $request->subtotal,
        ]);

        return redirect()->route('detail-servis.index')
            ->with('success', 'Data detail servis berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail data.
     */
    public function show(string $id)
    {
        $detailServis = DetailServis::with(['servis', 'sparepart'])->findOrFail($id);

        return view('detail_servis.show', compact('detailServis'));
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(string $id)
    {
        $detailServis = DetailServis::findOrFail($id);
        $servis = Servis::all();
        $sparepart = Sparepart::all();

        return view('detail_servis.edit', compact(
            'detailServis',
            'servis',
            'sparepart'
        ));
    }

    /**
     * Mengupdate data detail servis.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'idServis'    => 'required|exists:servis,idServis',
            'idSparepart' => 'required|exists:sparepart,idSparepart',
            'qty'         => 'required|integer|min:1',
            'biayaJasa'   => 'required|numeric|min:0',
            'subtotal'    => 'required|numeric|min:0',
        ]);

        $detailServis = DetailServis::findOrFail($id);

        $detailServis->update([
            'idServis'    => $request->idServis,
            'idSparepart' => $request->idSparepart,
            'qty'         => $request->qty,
            'biayaJasa'   => $request->biayaJasa,
            'subtotal'    => $request->subtotal,
        ]);

        return redirect()->route('detail-servis.index')
            ->with('success', 'Data detail servis berhasil diperbarui.');
    }

    /**
     * Menghapus data detail servis.
     */
    public function destroy(string $id)
    {
        $detailServis = DetailServis::findOrFail($id);

        $detailServis->delete();

        return redirect()->route('detail-servis.index')
            ->with('success', 'Data detail servis berhasil dihapus.');
    }
}