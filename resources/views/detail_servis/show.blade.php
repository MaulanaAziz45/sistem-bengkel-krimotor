@extends('layouts.admin')

@section('title', 'Detail Data Servis')
@section('eyebrow', 'Transaksi')

@section('toolbar')
    <a class="button-secondary" href="{{ route('detail-servis.index') }}">Kembali</a>
    <a class="button" href="{{ route('detail-servis.edit', $detailServis->idDetail) }}">Edit Data</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Detail Servis #{{ $detailServis->idDetail }}</h2>
                <p class="muted" style="margin:6px 0 0;">Rincian sparepart dan biaya.</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="data-grid">
                <div class="stat-card"><span>Servis</span><strong style="font-size:18px;">#{{ $detailServis->servis?->idServis ?? $detailServis->idServis }}</strong></div>
                <div class="stat-card"><span>Sparepart</span><strong style="font-size:18px;">{{ $detailServis->sparepart?->nama ?? '-' }}</strong></div>
                <div class="stat-card"><span>Qty</span><strong style="font-size:18px;">{{ $detailServis->qty }}</strong></div>
                <div class="stat-card"><span>Biaya Jasa</span><strong style="font-size:18px;">Rp {{ number_format($detailServis->biayaJasa, 0, ',', '.') }}</strong></div>
                <div class="stat-card"><span>Subtotal</span><strong style="font-size:18px;">Rp {{ number_format($detailServis->subtotal, 0, ',', '.') }}</strong></div>
            </div>
        </div>
    </section>
@endsection
