@extends('layouts.admin')

@section('title', 'Dashboard Toko Krimotor')
@section('eyebrow', 'Pusat Kendali Admin')

@section('toolbar')
    <a class="button-secondary" href="{{ route('pelanggan.index') }}">Kelola Data</a>
    <a class="button" href="{{ route('servis.create') }}">Buat Servis</a>
@endsection

@section('content')
    <div class="stats-grid">
        <div class="stat-card"><span>Pelanggan</span><strong>{{ $stats['pelanggan'] }}</strong></div>
        <div class="stat-card"><span>Kendaraan</span><strong>{{ $stats['kendaraan'] }}</strong></div>
        <div class="stat-card"><span>Mekanik</span><strong>{{ $stats['mekanik'] }}</strong></div>
        <div class="stat-card"><span>Sparepart</span><strong>{{ $stats['sparepart'] }}</strong></div>
        <div class="stat-card"><span>Servis</span><strong>{{ $stats['servis'] }}</strong></div>
        <div class="stat-card"><span>Detail Servis</span><strong>{{ $stats['detailServis'] }}</strong></div>
    </div>

    <div class="data-grid">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 style="margin:0;">Ringkasan Dashboard</h2>
                    <p class="muted" style="margin:6px 0 0;">Akses cepat ke seluruh modul data bengkel.</p>
                </div>
                <span class="badge">Aktif</span>
            </div>
            <div class="panel-body">
                <div class="actions-inline">
                    <a class="button-secondary" href="{{ route('pelanggan.index') }}">Pelanggan</a>
                    <a class="button-secondary" href="{{ route('kendaraan.index') }}">Kendaraan</a>
                    <a class="button-secondary" href="{{ route('mekanik.index') }}">Mekanik</a>
                    <a class="button-secondary" href="{{ route('sparepart.index') }}">Sparepart</a>
                    <a class="button-secondary" href="{{ route('servis.index') }}">Servis</a>
                    <a class="button-secondary" href="{{ route('detail-servis.index') }}">Detail Servis</a>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 style="margin:0;">Catatan Operasional</h2>
                    <p class="muted" style="margin:6px 0 0;">Gunakan tabel CRUD di bawah untuk melihat, menambah, mengubah, dan menghapus data.</p>
                </div>
            </div>
            <div class="panel-body">
                <div class="empty-state">
                    Dashboard ini sudah terhubung ke model, controller, dan relasi database yang ada.
                </div>
            </div>
        </section>
    </div>

    <div class="data-grid" style="margin-top:18px;">
        <section class="panel">
            <div class="panel-header">
                <div><h2 style="margin:0;">Pelanggan Terbaru</h2></div>
                <a class="button-link" href="{{ route('pelanggan.index') }}">Lihat semua</a>
            </div>
            <div class="panel-body">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama</th><th>Alamat</th><th>No HP</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPelanggan as $item)
                            <tr>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->noHP }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="empty-state">Belum ada data pelanggan.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div><h2 style="margin:0;">Kendaraan Terbaru</h2></div>
                <a class="button-link" href="{{ route('kendaraan.index') }}">Lihat semua</a>
            </div>
            <div class="panel-body">
                <table class="data-table">
                    <thead>
                        <tr><th>No Polisi</th><th>Pelanggan</th><th>Unit</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentKendaraan as $item)
                            <tr>
                                <td>{{ $item->noPolisi }}</td>
                                <td>{{ $item->pelanggan?->nama ?? '-' }}</td>
                                <td>{{ $item->merk }} {{ $item->tipe }} ({{ $item->tahun }})</td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="empty-state">Belum ada data kendaraan.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div><h2 style="margin:0;">Mekanik Terbaru</h2></div>
                <a class="button-link" href="{{ route('mekanik.index') }}">Lihat semua</a>
            </div>
            <div class="panel-body">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama</th><th>Keahlian</th><th>No HP</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentMekanik as $item)
                            <tr>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->keahlian }}</td>
                                <td>{{ $item->noHP }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="empty-state">Belum ada data mekanik.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div><h2 style="margin:0;">Sparepart Terbaru</h2></div>
                <a class="button-link" href="{{ route('sparepart.index') }}">Lihat semua</a>
            </div>
            <div class="panel-body">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentSparepart as $item)
                            <tr>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ $item->stok }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="empty-state">Belum ada data sparepart.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div><h2 style="margin:0;">Servis Terbaru</h2></div>
                <a class="button-link" href="{{ route('servis.index') }}">Lihat semua</a>
            </div>
            <div class="panel-body">
                <table class="data-table">
                    <thead>
                        <tr><th>Tanggal</th><th>Kendaraan</th><th>Mekanik</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentServis as $item)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                <td>{{ $item->kendaraan?->noPolisi ?? '-' }}</td>
                                <td>{{ $item->mekanik?->nama ?? '-' }}</td>
                                <td>Rp {{ number_format($item->totalBiaya, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="empty-state">Belum ada data servis.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div><h2 style="margin:0;">Detail Servis Terbaru</h2></div>
                <a class="button-link" href="{{ route('detail-servis.index') }}">Lihat semua</a>
            </div>
            <div class="panel-body">
                <table class="data-table">
                    <thead>
                        <tr><th>Servis</th><th>Sparepart</th><th>Qty</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentDetailServis as $item)
                            <tr>
                                <td>#{{ $item->idServis }}</td>
                                <td>{{ $item->sparepart?->nama ?? '-' }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="empty-state">Belum ada data detail servis.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection