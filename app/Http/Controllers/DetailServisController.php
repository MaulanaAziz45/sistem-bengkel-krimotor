<?php

namespace App\Http\Controllers;

use App\Models\DetailServis;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailServisController extends Controller
{
	public function store(Request $request)
	{
		$validated = $request->validate([
			'idServis' => 'required|exists:servis,idServis',
			'idJasa' => 'nullable|exists:jasas,id',
			'idSparepart' => 'nullable|exists:sparepart,idSparepart',
			'qty' => 'required|integer|min:1',
			'harga' => 'required|numeric|min:0',
			'subtotal' => 'required|numeric|min:0',
		]);

		return DB::transaction(function () use ($validated) {
			if (!empty($validated['idSparepart'])) {
				$sparepart = Sparepart::whereKey($validated['idSparepart'])->lockForUpdate()->firstOrFail();

				if ($sparepart->stok < $validated['qty']) {
					return back()
						->withErrors(['qty' => 'Stok sparepart tidak cukup untuk pemakaian ini.'])
						->withInput();
				}

				$sparepart->decrement('stok', $validated['qty']);
			}

			DetailServis::create($validated);

			return redirect()->back()->with('success', 'Detail servis berhasil disimpan.');
		});
	}

	public function update(Request $request, string $id)
	{
		$validated = $request->validate([
			'idServis' => 'required|exists:servis,idServis',
			'idJasa' => 'nullable|exists:jasas,id',
			'idSparepart' => 'nullable|exists:sparepart,idSparepart',
			'qty' => 'required|integer|min:1',
			'harga' => 'required|numeric|min:0',
			'subtotal' => 'required|numeric|min:0',
		]);

		return DB::transaction(function () use ($validated, $id) {
			$detail = DetailServis::lockForUpdate()->findOrFail($id);

			if (!empty($detail->idSparepart)) {
				Sparepart::whereKey($detail->idSparepart)->lockForUpdate()->firstOrFail()->increment('stok', $detail->qty);
			}

			if (!empty($validated['idSparepart'])) {
				$sparepart = Sparepart::whereKey($validated['idSparepart'])->lockForUpdate()->firstOrFail();

				if ($sparepart->stok < $validated['qty']) {
					return back()
						->withErrors(['qty' => 'Stok sparepart tidak cukup untuk pemakaian ini.'])
						->withInput();
				}

				$sparepart->decrement('stok', $validated['qty']);
			}

			$detail->update($validated);

			return redirect()->back()->with('success', 'Detail servis berhasil diperbarui.');
		});
	}

	public function destroy(string $id)
	{
		return DB::transaction(function () use ($id) {
			$detail = DetailServis::lockForUpdate()->findOrFail($id);

			if (!empty($detail->idSparepart)) {
				Sparepart::whereKey($detail->idSparepart)->lockForUpdate()->firstOrFail()->increment('stok', $detail->qty);
			}

			$detail->delete();

			return redirect()->back()->with('success', 'Detail servis berhasil dihapus.');
		});
	}
}
