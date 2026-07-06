@extends('layouts.admin')

@section('title', 'Edit Pelanggan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('pelanggan.index') }}">Kembali</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Form Edit Pelanggan</h2>
                <p class="muted" style="margin:6px 0 0;">Perbarui data pelanggan yang sudah tersimpan.</p>
            </div>
        </div>

        <div class="panel-body">
            <form method="POST" action="{{ route('pelanggan.update', $pelanggan->idPelanggan) }}" class="form-grid">
                @csrf
                @method('PUT')
                <div>
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required>
                    @error('nama')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $pelanggan->alamat) }}" required>
                    @error('alamat')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>No HP</label>
                    <input type="text" name="noHP" value="{{ old('noHP', $pelanggan->noHP) }}" required>
                    @error('noHP')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="actions-inline">
                    <button type="submit" class="button">Update</button>
                    <a href="{{ route('pelanggan.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
