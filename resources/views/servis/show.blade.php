@extends('layouts.admin')

@section('title', 'Detail Servis')
@section('eyebrow', 'Transaksi')

@section('toolbar')
    <a class="button-secondary" href="{{ route('servis.index') }}">Kembali</a>
    <a class="button" href="{{ route('servis.edit', $servis->idServis) }}">Edit Data</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Servis #{{ $servis->idServis }}</h2>
                <p class="muted" style="margin:6px 0 0;">{{ \Illuminate\Support\Carbon::parse($servis->tanggal)->format('d M Y') }}</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="data-grid">
                <div class="stat-card"><span>Kendaraan</span><strong style="font-size:18px;">{{ $servis->kendaraan?->noPolisi ?? '-' }}</strong></div>
                <div class="stat-card"><span>Mekanik</span><strong style="font-size:18px;">{{ $servis->mekanik?->nama ?? '-' }}</strong></div>
                <div class="stat-card"><span>Biaya Jasa</span><strong style="font-size:18px;">Rp {{ number_format($servis->biayaJasa, 0, ',', '.') }}</strong></div>
                <div class="stat-card"><span>Total Biaya</span><strong style="font-size:18px;">Rp {{ number_format($servis->totalBiaya, 0, ',', '.') }}</strong></div>
            </div>
            <div class="stat-card" style="margin-top:18px;">
                <span>Keluhan</span>
                <strong style="font-size:16px; line-height:1.7; font-weight:600;">{{ $servis->keluhan }}</strong>
            </div>
        </div>
    </section>
@endsection
