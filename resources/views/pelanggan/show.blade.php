@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('pelanggan.index') }}">Kembali</a>
    <a class="button-secondary" href="{{ route('mekanik.index') }}">Mekanik</a>
    <a class="button" href="{{ route('pelanggan.edit', $pelanggan->idPelanggan) }}">Edit Data</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">{{ $pelanggan->nama }}</h2>
                <p class="muted" style="margin:6px 0 0;">Detail data servis pelanggan yang tersinkron dengan sparepart.</p>
            </div>
        </div>

        <div class="panel-body">
            <div class="data-grid">
                <div class="stat-card">
                    <span>Jenis Kerusakan</span>
                    <strong style="font-size:18px;">{{ $pelanggan->jenis_kerusakan ?? '-' }}</strong>
                </div>
                <div class="stat-card">
                    <span>Yang Diperbaiki</span>
                    <strong style="font-size:18px;">{{ $pelanggan->yang_diperbaiki ?? '-' }}</strong>
                </div>
                <div class="stat-card">
                    <span>Harga</span>
                    <strong style="font-size:18px;">Rp {{ number_format($pelanggan->harga ?? 0, 0, ',', '.') }}</strong>
                </div>
                <div class="stat-card">
                    <span>Motor</span>
                    <strong style="font-size:18px;">
                        {{ $servisTerbaru?->kendaraan?->merk ?? '-' }}
                        {{ $servisTerbaru?->kendaraan?->tipe ?? '' }}
                        @if ($servisTerbaru?->kendaraan)
                            <span style="display:block; font-size:14px; font-weight:500; color:var(--muted); margin-top:4px;">
                                {{ $servisTerbaru->kendaraan->noPolisi }}
                            </span>
                        @endif
                    </strong>
                </div>
                <div class="stat-card">
                    <span>Mekanik</span>
                    <strong style="font-size:18px;">{{ $servisTerbaru?->mekanik?->nama ?? '-' }}</strong>
                </div>
                <div class="stat-card">
                    <span>Sparepart Total</span>
                    <strong style="font-size:18px;">
                        {{ $servisTerbaru ? $servisTerbaru->detailServis->whereNotNull('idSparepart')->count() : 0 }} item
                    </strong>
                </div>
            </div>

            <div class="panel" style="margin-top:18px; background:rgba(255,255,255,.35);">
                <div class="panel-header">
                    <div>
                        <h3 style="margin:0;">Sparepart Terpakai</h3>
                        <p class="muted" style="margin:6px 0 0;">Data ini akan jadi dasar sinkron stok sparepart saat servis disimpan.</p>
                    </div>
                </div>
                <div class="panel-body">
                    @if ($servisTerbaru && $servisTerbaru->detailServis->whereNotNull('idSparepart')->count())
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Sparepart</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($servisTerbaru->detailServis->whereNotNull('idSparepart') as $detail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $detail->sparepart?->nama ?? '-' }}</td>
                                        <td>{{ $detail->qty }}</td>
                                        <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state">Belum ada sparepart yang terhubung ke pelanggan ini.</div>
                    @endif
                </div>
            </div>

            <div class="panel" style="margin-top:18px; background:rgba(255,255,255,.35);">
                <div class="panel-header">
                    <div>
                        <h3 style="margin:0;">Riwayat Servis</h3>
                        <p class="muted" style="margin:6px 0 0;">Daftar servis pelanggan yang terhubung ke motor, mekanik, dan sparepart.</p>
                    </div>
                </div>
                <div class="panel-body">
                    @if ($riwayatServis->count())
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tanggal</th>
                                    <th>Motor</th>
                                    <th>Kerusakan</th>
                                    <th>Mekanik</th>
                                    <th>Sparepart</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riwayatServis as $servis)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ \Illuminate\Support\Carbon::parse($servis->tanggal)->format('d M Y') }}</td>
                                        <td>
                                            {{ $servis->kendaraan?->merk ?? '-' }}
                                            {{ $servis->kendaraan?->tipe ?? '' }}
                                        </td>
                                        <td>{{ $servis->keluhan }}</td>
                                        <td>{{ $servis->mekanik?->nama ?? '-' }}</td>
                                        <td>
                                            @php
                                                $namaSparepart = $servis->detailServis
                                                    ->pluck('sparepart.nama')
                                                    ->filter()
                                                    ->unique()
                                                    ->values();
                                            @endphp
                                            {{ $namaSparepart->isNotEmpty() ? $namaSparepart->implode(', ') : '-' }}
                                        </td>
                                        <td>Rp {{ number_format($servis->totalBiaya, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state">Belum ada servis untuk pelanggan ini.</div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
