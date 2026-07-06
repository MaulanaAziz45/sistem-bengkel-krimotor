@extends('layouts.admin')

@section('title', 'Tambah Mekanik')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('mekanik.index') }}">Kembali</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header"><div><h2 style="margin:0;">Form Mekanik</h2></div></div>
        <div class="panel-body">
            <form method="POST" action="{{ route('mekanik.store') }}" class="form-grid">
                @csrf
                <div>
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required>
                    @error('nama')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Keahlian</label>
                    <input type="text" name="keahlian" value="{{ old('keahlian') }}" required>
                    @error('keahlian')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>No HP</label>
                    <input type="text" name="noHP" value="{{ old('noHP') }}" required>
                    @error('noHP')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="full actions-inline">
                    <button type="submit" class="button">Simpan</button>
                    <a href="{{ route('mekanik.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
