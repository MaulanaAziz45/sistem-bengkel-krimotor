@extends('layouts.admin')

@section('title', 'Edit Detail Servis')
@section('eyebrow', 'Transaksi')

@section('toolbar')
    <a class="button-secondary" href="{{ route('detail-servis.index') }}">Kembali</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header"><div><h2 style="margin:0;">Form Edit Detail Servis</h2></div></div>
        <div class="panel-body">
            <form method="POST" action="{{ route('detail-servis.update', $detailServis->idDetail) }}" class="form-grid">
                @csrf
                @method('PUT')
                <div>
                    <label>Servis</label>
                    <select name="idServis" required>
                        <option value="">Pilih servis</option>
                        @foreach ($servis as $item)
                            <option value="{{ $item->idServis }}" @selected(old('idServis', $detailServis->idServis) == $item->idServis)>#{{ $item->idServis }} - {{ $item->kendaraan?->noPolisi ?? '-' }}</option>
                        @endforeach
                    </select>
                    @error('idServis')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Sparepart</label>
                    <select name="idSparepart" required>
                        <option value="">Pilih sparepart</option>
                        @foreach ($sparepart as $item)
                            <option value="{{ $item->idSparepart }}" @selected(old('idSparepart', $detailServis->idSparepart) == $item->idSparepart)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                    @error('idSparepart')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Qty</label>
                    <input type="number" name="qty" min="1" value="{{ old('qty', $detailServis->qty) }}" required>
                    @error('qty')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Biaya Jasa</label>
                    <input type="number" name="biayaJasa" min="0" step="0.01" value="{{ old('biayaJasa', $detailServis->biayaJasa) }}" required>
                    @error('biayaJasa')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Subtotal</label>
                    <input type="number" name="subtotal" min="0" step="0.01" value="{{ old('subtotal', $detailServis->subtotal) }}" required>
                    @error('subtotal')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="full actions-inline">
                    <button type="submit" class="button">Update</button>
                    <a href="{{ route('detail-servis.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
