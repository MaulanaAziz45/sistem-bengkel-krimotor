@extends('layouts.admin')

@section('title', 'Tambah Pelanggan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('pelanggan.index') }}">Kembali</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Form Pelanggan</h2>
                <p class="muted" style="margin:6px 0 0;">Masukkan data pelanggan baru.</p>
            </div>
        </div>

        <div class="panel-body">
            <form method="POST" action="{{ route('pelanggan.store') }}" class="form-grid">
                @csrf
                <div>
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required>
                    @error('nama')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}" required>
                    @error('alamat')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>No HP</label>
                    <input type="text" name="noHP" value="{{ old('noHP') }}" required>
                    @error('noHP')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="actions-inline">
                    <button type="submit" class="button">Simpan</button>
                    <a href="{{ route('pelanggan.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
