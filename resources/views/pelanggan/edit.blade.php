@extends('layouts.admin')

@section('title', 'Edit Pelanggan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('pelanggan.index') }}">Kembali</a>
    <a class="button-secondary" href="{{ route('mekanik.index') }}">Mekanik</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Form Edit Pelanggan</h2>
                <p class="muted" style="margin:6px 0 0;">Perbarui data servis pelanggan. Alamat dan nomor HP sudah tidak dipakai.</p>
            </div>
        </div>

        <div class="panel-body">
            <div class="panel" style="margin-bottom:18px; background:rgba(255,255,255,.35);">
                <div class="panel-header">
                    <div>
                        <h3 style="margin:0;">Status Sinkron</h3>
                        <p class="muted" style="margin:6px 0 0;">Bagian ini mengikuti data servis dan sparepart yang terhubung.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="data-grid">
                        <div class="stat-card"><span>Nama</span><strong style="font-size:18px;">{{ $pelanggan->nama }}</strong></div>
                        <div class="stat-card"><span>Jenis Kerusakan</span><strong style="font-size:18px;">{{ $pelanggan->jenis_kerusakan ?? '-' }}</strong></div>
                        <div class="stat-card"><span>Yang Diperbaiki</span><strong style="font-size:18px;">{{ $pelanggan->yang_diperbaiki ?? '-' }}</strong></div>
                        <div class="stat-card"><span>Harga</span><strong style="font-size:18px;">Rp {{ number_format($pelanggan->harga ?? 0, 0, ',', '.') }}</strong></div>
                    </div>
                </div>
            </div>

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
                <div>
                    <label>Jenis Kerusakan</label>
                    <input type="text" name="jenis_kerusakan" value="{{ old('jenis_kerusakan', $pelanggan->jenis_kerusakan) }}" required>
                    @error('jenis_kerusakan')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Yang Diperbaiki</label>
                    <input type="text" name="yang_diperbaiki" value="{{ old('yang_diperbaiki', $pelanggan->yang_diperbaiki) }}" required>
                    @error('yang_diperbaiki')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Harga</label>
                    <input type="number" name="harga" min="0" step="0.01" value="{{ old('harga', $pelanggan->harga) }}" required>
                    @error('harga')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="actions-inline">
                    <button type="submit" class="button">Update</button>
                    <a href="{{ route('pelanggan.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
