@extends('layouts.admin')

@section('title', 'Detail Kendaraan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('kendaraan.index') }}">Kembali</a>
    <a class="button" href="{{ route('kendaraan.edit', $kendaraan->idKendaraan) }}">Edit Data</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">{{ $kendaraan->noPolisi }}</h2>
                <p class="muted" style="margin:6px 0 0;">{{ $kendaraan->merk }} {{ $kendaraan->tipe }}</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="data-grid">
                <div class="stat-card"><span>Pelanggan</span><strong style="font-size:18px;">{{ $kendaraan->pelanggan?->nama ?? '-' }}</strong></div>
                <div class="stat-card"><span>Tahun</span><strong style="font-size:18px;">{{ $kendaraan->tahun }}</strong></div>
            </div>
        </div>
    </section>
@endsection
