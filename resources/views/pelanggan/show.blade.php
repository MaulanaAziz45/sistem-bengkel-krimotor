@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('pelanggan.index') }}">Kembali</a>
    <a class="button" href="{{ route('pelanggan.edit', $pelanggan->idPelanggan) }}">Edit Data</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">{{ $pelanggan->nama }}</h2>
                <p class="muted" style="margin:6px 0 0;">Detail informasi pelanggan.</p>
            </div>
        </div>

        <div class="panel-body">
            <div class="data-grid">
                <div class="stat-card">
                    <span>Alamat</span>
                    <strong style="font-size:18px;">{{ $pelanggan->alamat }}</strong>
                </div>
                <div class="stat-card">
                    <span>No HP</span>
                    <strong style="font-size:18px;">{{ $pelanggan->noHP }}</strong>
                </div>
            </div>
        </div>
    </section>
@endsection
