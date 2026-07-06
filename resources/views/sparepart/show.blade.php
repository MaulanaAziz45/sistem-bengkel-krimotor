@extends('layouts.admin')

@section('title', 'Detail Sparepart')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('sparepart.index') }}">Kembali</a>
    <a class="button" href="{{ route('sparepart.edit', $sparepart->idSparepart) }}">Edit Data</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">{{ $sparepart->nama }}</h2>
                <p class="muted" style="margin:6px 0 0;">{{ $sparepart->kategori }}</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="data-grid">
                <div class="stat-card"><span>Stok</span><strong style="font-size:18px;">{{ $sparepart->stok }}</strong></div>
                <div class="stat-card"><span>Harga</span><strong style="font-size:18px;">Rp {{ number_format($sparepart->harga, 0, ',', '.') }}</strong></div>
            </div>
        </div>
    </section>
@endsection
