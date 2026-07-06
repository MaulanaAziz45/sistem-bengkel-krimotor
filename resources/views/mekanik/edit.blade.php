@extends('layouts.admin')

@section('title', 'Edit Mekanik')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('mekanik.index') }}">Kembali</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header"><div><h2 style="margin:0;">Form Edit Mekanik</h2></div></div>
        <div class="panel-body">
            <form method="POST" action="{{ route('mekanik.update', $mekanik->idMekanik) }}" class="form-grid">
                @csrf
                @method('PUT')
                <div>
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $mekanik->nama) }}" required>
                    @error('nama')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>Keahlian</label>
                    <input type="text" name="keahlian" value="{{ old('keahlian', $mekanik->keahlian) }}" required>
                    @error('keahlian')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label>No HP</label>
                    <input type="text" name="noHP" value="{{ old('noHP', $mekanik->noHP) }}" required>
                    @error('noHP')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="full actions-inline">
                    <button type="submit" class="button">Update</button>
                    <a href="{{ route('mekanik.index') }}" class="button-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
