@extends('layouts.admin')

@section('title', 'Tambah Servis')
@section('eyebrow', 'Transaksi')

@section('toolbar')
    <a class="button-secondary" href="{{ route('servis.index') }}">Kembali</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header"><div><h2 style="margin:0;">Form Servis</h2></div></div>
        <div class="panel-body">
            <form method="POST" action="{{ route('servis.store') }}" class="form-grid">
                @csrf
                <div>
                    <label>Kendaraan</label>
                    <select name="idKendaraan" required>
                        <option value="">Pilih kendaraan</option>
                        @foreach ($kendaraan as $item)
                            <option value="{{ $item->idKendaraan }}" @selected(old('idKendaraan') == $item->idKendaraan)>{{ $item->noPolisi }} - {{ $item->merk }} {{ $item->tipe }}</option>
                        @endforeach
                    </select>
                    @error('idKendaraan')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Mekanik</label>
                    <select name="idMekanik" required>
                        <option value="">Pilih mekanik</option>
                        @foreach ($mekanik as $item)
                            <option value="{{ $item->idMekanik }}" @selected(old('idMekanik') == $item->idMekanik)>{{ $item->nama }} - {{ $item->keahlian }}</option>
                        @endforeach
                    </select>
                    @error('idMekanik')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal') }}" required>
                    @error('tanggal')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Biaya Jasa</label>
                    <input type="number" name="biayaJasa" min="0" step="0.01" value="{{ old('biayaJasa') }}" required>
                    @error('biayaJasa')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Total Biaya</label>
                    <input type="number" name="totalBiaya" min="0" step="0.01" value="{{ old('totalBiaya') }}" required>
                    @error('totalBiaya')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="full">
                    <label>Keluhan</label>
                    <textarea name="keluhan" required>{{ old('keluhan') }}</textarea>
                    @error('keluhan')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="full actions-inline">
                    <button type="submit" class="button">Simpan</button>
                    <a href="{{ route('servis.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
