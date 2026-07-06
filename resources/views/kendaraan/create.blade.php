@extends('layouts.admin')

@section('title', 'Tambah Kendaraan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('kendaraan.index') }}">Kembali</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Form Kendaraan</h2>
                <p class="muted" style="margin:6px 0 0;">Tambahkan kendaraan yang dimiliki pelanggan.</p>
            </div>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{ route('kendaraan.store') }}" class="form-grid">
                @csrf
                <div>
                    <label>Pelanggan</label>
                    <select name="idPelanggan" required>
                        <option value="">Pilih pelanggan</option>
                        @foreach ($pelanggan as $item)
                            <option value="{{ $item->idPelanggan }}" @selected(old('idPelanggan') == $item->idPelanggan)>{{ $item->nama }}</option>
                        @endforeach
                    </select>
                    @error('idPelanggan')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>No Polisi</label>
                    <input type="text" name="noPolisi" value="{{ old('noPolisi') }}" required>
                    @error('noPolisi')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Merk</label>
                    <input type="text" name="merk" value="{{ old('merk') }}" required>
                    @error('merk')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Tipe</label>
                    <input type="text" name="tipe" value="{{ old('tipe') }}" required>
                    @error('tipe')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Tahun</label>
                    <input type="number" name="tahun" value="{{ old('tahun') }}" min="1900" max="{{ date('Y') }}" required>
                    @error('tahun')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="actions-inline">
                    <button type="submit" class="button">Simpan</button>
                    <a href="{{ route('kendaraan.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
