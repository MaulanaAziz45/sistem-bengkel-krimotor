@extends('layouts.admin')

@section('title', 'Detail Sparepart')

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
            <div class="data-grid" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
                <div class="stat-card" style="padding:24px;">
                    <span>Stok</span>
                    @if($sparepart->stok >= 10)
                        <strong style="font-size:20px;color:#166534;">{{ $sparepart->stok }} unit tersedia</strong>
                    @else
                        <strong style="font-size:20px;color:#991b1b;">{{ $sparepart->stok }} unit tersisa</strong>
                    @endif
                    <p class="muted" style="margin:10px 0 0;">{{ $sparepart->stok >= 10 ? 'Stok masih aman.' : 'Stok sudah menipis, sebaiknya restock.' }}</p>
                </div>
                <div class="stat-card" style="padding:24px;"><span>Harga</span><strong style="font-size:20px;">Rp {{ number_format($sparepart->harga, 0, ',', '.') }}</strong><p class="muted" style="margin:10px 0 0;">Harga satuan sparepart.</p></div>
            </div>
        </div>
    </section>
@endsection
