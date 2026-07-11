@extends('layouts.admin')

@section('title', 'Tambah Sparepart')

@section('toolbar')
    <a class="button-secondary" href="{{ route('sparepart.index') }}">Kembali</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Tambah Sparepart</h2>
                <p class="muted" style="margin:6px 0 0;">Form CRUD yang simpel dan mudah dipakai.</p>
            </div>
        </div>
        <div class="panel-body">
            <form method="POST" action="{{ route('sparepart.store') }}" class="form-grid" style="max-width:720px;">
                @csrf
                <div>
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required>
                    @error('nama')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori') }}" required>
                    @error('kategori')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" min="0" value="{{ old('stok') }}" required>
                    @error('stok')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Harga</label>
                    <input type="number" name="harga" min="0" step="0.01" value="{{ old('harga') }}" required>
                    @error('harga')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="full actions-inline">
                    <button type="submit" class="button">Simpan</button>
                    <a href="{{ route('sparepart.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
