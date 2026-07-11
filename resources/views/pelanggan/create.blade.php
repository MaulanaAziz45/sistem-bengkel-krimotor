@extends('layouts.admin')

@section('title', 'Tambah Pelanggan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('pelanggan.index') }}">Kembali</a>
    <a class="button-secondary" href="{{ route('mekanik.index') }}">Mekanik</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Form Pelanggan</h2>
                <p class="muted" style="margin:6px 0 0;">Masukkan data servis pelanggan: nama, jenis kerusakan, barang yang diperbaiki, dan harga.</p>
            </div>
        </div>

        <div class="panel-body">
            <div class="panel" style="margin-bottom:18px; background:rgba(255,255,255,.35);">
                <div class="panel-header">
                    <div>
                        <h3 style="margin:0;">Alur Sinkron Data</h3>
                        <p class="muted" style="margin:6px 0 0;">Bagian pelanggan sekarang mengikuti data servis, dan sparepart tetap disinkron dari transaksi servis.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="data-grid">
                        <div class="stat-card"><span>Nama</span><strong style="font-size:18px;">Pelanggan servis</strong></div>
                        <div class="stat-card"><span>Jenis Kerusakan</span><strong style="font-size:18px;">Wajib diisi</strong></div>
                        <div class="stat-card"><span>Yang Diperbaiki</span><strong style="font-size:18px;">Wajib diisi</strong></div>
                        <div class="stat-card"><span>Harga</span><strong style="font-size:18px;">Wajib diisi</strong></div>
                    </div>
                </div>
            </div>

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
                <div>
                    <label>Jenis Kerusakan</label>
                    <input type="text" name="jenis_kerusakan" value="{{ old('jenis_kerusakan') }}" required>
                    @error('jenis_kerusakan')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Yang Diperbaiki</label>
                    <input type="text" name="yang_diperbaiki" value="{{ old('yang_diperbaiki') }}" required>
                    @error('yang_diperbaiki')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Harga</label>
                    <input type="number" name="harga" min="0" step="0.01" value="{{ old('harga') }}" required>
                    @error('harga')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="actions-inline">
                    <button type="submit" class="button">Simpan</button>
                    <a href="{{ route('pelanggan.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
