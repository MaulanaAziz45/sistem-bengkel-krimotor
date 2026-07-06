@extends('layouts.admin')

@section('title', 'Edit Sparepart')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('sparepart.index') }}">Kembali</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header"><div><h2 style="margin:0;">Form Edit Sparepart</h2></div></div>
        <div class="panel-body">
            <form method="POST" action="{{ route('sparepart.update', $sparepart->idSparepart) }}" class="form-grid">
                @csrf
                @method('PUT')
                <div>
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $sparepart->nama) }}" required>
                    @error('nama')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $sparepart->kategori) }}" required>
                    @error('kategori')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" min="0" value="{{ old('stok', $sparepart->stok) }}" required>
                    @error('stok')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Harga</label>
                    <input type="number" name="harga" min="0" step="0.01" value="{{ old('harga', $sparepart->harga) }}" required>
                    @error('harga')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="full actions-inline">
                    <button type="submit" class="button">Update</button>
                    <a href="{{ route('sparepart.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
