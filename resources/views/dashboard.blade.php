@extends('layouts.admin')

@section('title', 'Dashboard Toko Krimotor')
@section('eyebrow', 'Pusat Kendali Admin')

@section('toolbar')
    <a class="button-secondary" href="{{ route('pelanggan.index') }}" style="background: rgba(255,255,255,0.05); color: #ffffff; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 10px 20px; font-weight: 700; text-decoration: none; font-size: 13px; transition: all 0.3s; text-transform: uppercase;">Kelola Data</a>
    <a class="button" href="{{ route('servis.create') }}" style="background: #ccff00; color: #000000; border-radius: 12px; padding: 10px 20px; font-weight: 800; text-decoration: none; font-size: 13px; box-shadow: 0 0 15px rgba(204, 255, 0, 0.3); transition: all 0.3s; text-transform: uppercase;">Buat Servis</a>
@endsection

@section('content')
    <style>
        .stat-value-default { color: #ffffff; }
        .stat-value-mekanik { color: #ccff00; }
        .stat-value-servis { color: #00e5ff; }
        
        /* Kelas utilitas untuk baris tabel atau data dinamis */
        .text-neon-yellow { color: #ccff00 !important; }
        .text-neon-cyan { color: #00e5ff !important; }
        .text-stok-aman { color: #e2e8f0; }
        .text-stok-kritis { color: #ff4a4a; }
    </style>

    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin-bottom: 24px;">
        @foreach([
            ['label' => 'Pelanggan', 'value' => $stats['pelanggan'], 'class' => 'stat-value-default'],
            ['label' => 'Kendaraan', 'value' => $stats['kendaraan'], 'class' => 'stat-value-default'],
            ['label' => 'Mekanik', 'value' => $stats['mekanik'], 'class' => 'stat-value-mekanik'],
            ['label' => 'Sparepart', 'value' => $stats['sparepart'], 'class' => 'stat-value-default'],
            ['label' => 'Servis', 'value' => $stats['servis'], 'class' => 'stat-value-servis'],
            ['label' => 'Detail Servis', 'value' => $stats['detailServis'], 'class' => 'stat-value-default']
        ] as $stat)
        <div class="stat-card" style="background: linear-gradient(135deg, #111827, #080c14); border: 1px solid rgba(255,255,255,0.05); border-radius: 20px; padding: 20px; text-align: left; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.4);">
            <span style="color: #94a3b8; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 8px;">{{ $stat['label'] }}</span>
            <strong class="{{ $stat['class'] }}" style="font-size: 32px; font-weight: 900; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $stat['value'] }}</strong>
        </div>
        @endforeach
    </div>

    <div class="data-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">
        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 24px;">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                <div>
                    <h2 style="margin: 0; color: #ffffff; font-size: 16px; font-weight: 800; text-transform: uppercase;">Ringkasan Dashboard</h2>
                    <p class="muted" style="margin: 6px 0 0; color: #64748b; font-size: 13px;">Akses cepat ke seluruh modul data bengkel.</p>
                </div>
                <span class="badge" style="background: rgba(204, 255, 0, 0.1); color: #ccff00; border: 1px solid rgba(204, 255, 0, 0.2); padding: 4px 12px; font-size: 11px; font-weight: 800; border-radius: 20px; letter-spacing: 0.05em;">AKTIF</span>
            </div>
            <div class="panel-body">
                <div class="actions-inline" style="display: flex; flex-wrap: wrap; gap: 10px;">
                    @foreach(['pelanggan' => 'Pelanggan', 'kendaraan' => 'Kendaraan', 'mekanik' => 'Mekanik', 'sparepart' => 'Sparepart', 'servis' => 'Servis', 'detail-servis' => 'Detail Servis'] as $route => $label)
                    <a class="button-secondary" href="{{ route($route.'.index') }}" style="background: rgba(255,255,255,0.03); color: #cbd5e1; border: 1px solid rgba(255,255,255,0.08); padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#ccff00'; this.style.color='#000000';" onmouseout="this.style.background='rgba(255,255,255,0.03)'; this.style.color='#cbd5e1';">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 24px;">
            <div class="panel-header" style="margin-bottom: 16px;">
                <h2 style="margin: 0; color: #ffffff; font-size: 16px; font-weight: 800; text-transform: uppercase;">Catatan Operasional</h2>
                <p class="muted" style="margin: 6px 0 0; color: #64748b; font-size: 13px;">Gunakan tabel CRUD di bawah untuk memantau arsitektur data bengkel.</p>
            </div>
            <div class="panel-body">
                <div class="empty-state" style="background: rgba(255,255,255,0.01); border: 1px dashed rgba(255,255,255,0.08); padding: 18px; border-radius: 16px; color: #94a3b8; font-size: 13px; line-height: 1.6;">
                    <span style="color: #ccff00; font-weight: 700;">Status Sinkronisasi:</span> Core dashboard terhubung penuh ke model, controller, dan relasi database skema mekanis secara *real-time*.
                </div>
            </div>
        </section>
    </div>

    <div class="data-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 20px;">
        
        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 20px;">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase;">Pelanggan Terbaru</h2>
                <a class="button-link" href="{{ route('pelanggan.index') }}" style="color: #ccff00; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body">
                <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);"><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Nama</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Alamat</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">No HP</th></tr>
                    </thead>
                    <tbody style="color: #e2e8f0;">
                        @forelse ($recentPelanggan as $item)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                                <td style="padding: 12px 8px; font-weight: 600;">{{ $item->nama }}</td>
                                <td style="padding: 12px 8px; color: #94a3b8;">{{ $item->alamat }}</td>
                                <td style="padding: 12px 8px; font-family: monospace;">{{ $item->noHP }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align: center; padding: 30px; color: #475569;">Belum ada data pelanggan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 20px;">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase;">Kendaraan Terbaru</h2>
                <a class="button-link" href="{{ route('kendaraan.index') }}" style="color: #ccff00; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body">
                <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);"><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">No Polisi</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Pelanggan</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Unit</th></tr>
                    </thead>
                    <tbody style="color: #e2e8f0;">
                        @forelse ($recentKendaraan as $item)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                                <td style="padding: 12px 8px;"><span style="background: rgba(255,255,255,0.05); padding: 3px 8px; border-radius: 6px; font-family: monospace; font-weight: 700;">{{ $item->noPolisi }}</span></td>
                                <td style="padding: 12px 8px; font-weight: 600;">{{ $item->pelanggan?->nama ?? '-' }}</td>
                                <td style="padding: 12px 8px; color: #94a3b8;">{{ $item->merk }} {{ $item->tipe }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align: center; padding: 30px; color: #475569;">Belum ada data kendaraan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 20px;">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase;">Mekanik Terbaru</h2>
                <a class="button-link" href="{{ route('mekanik.index') }}" style="color: #ccff00; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body">
                <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);"><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Nama</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Keahlian</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">No HP</th></tr>
                    </thead>
                    <tbody style="color: #e2e8f0;">
                        @forelse ($recentMekanik as $item)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                                <td class="text-neon-yellow" style="padding: 12px 8px; font-weight: 600;">{{ $item->nama }}</td>
                                <td style="padding: 12px 8px;"><span style="background: rgba(0, 229, 255, 0.1); color: #00e5ff; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">{{ $item->keahlian }}</span></td>
                                <td style="padding: 12px 8px; font-family: monospace;">{{ $item->noHP }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align: center; padding: 30px; color: #475569;">Belum ada data mekanik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 20px;">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase;">Sparepart Terbaru</h2>
                <a class="button-link" href="{{ route('sparepart.index') }}" style="color: #ccff00; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body">
                <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);"><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Nama</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Kategori</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Stok</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Harga</th></tr>
                    </thead>
                    <tbody style="color: #e2e8f0;">
                        @forelse ($recentSparepart as $item)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                                <td style="padding: 12px 8px; font-weight: 600;">{{ $item->nama }}</td>
                                <td style="padding: 12px 8px; color: #94a3b8;">{{ $item->kategori }}</td>
                                <td class="{{ $item->stok < 5 ? 'text-stok-kritis' : 'text-stok-aman' }}" style="padding: 12px 8px; font-weight: bold;">{{ $item->stok }}</td>
                                <td style="padding: 12px 8px; font-weight: 700; text-align: right;">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align: center; padding: 30px; color: #475569;">Belum ada data sparepart.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 20px;">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase;">Servis Terbaru</h2>
                <a class="button-link" href="{{ route('servis.index') }}" style="color: #ccff00; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body">
                <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);"><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Tanggal</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Kendaraan</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Total</th></tr>
                    </thead>
                    <tbody style="color: #e2e8f0;">
                        @forelse ($recentServis as $item)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                                <td style="padding: 12px 8px; color: #94a3b8;">{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                <td style="padding: 12px 8px; font-family: monospace;">{{ $item->kendaraan?->noPolisi ?? '-' }}</td>
                                class="text-neon-cyan" <td style="padding: 12px 8px; font-weight: 800;">Rp {{ number_format($item->totalBiaya, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align: center; padding: 30px; color: #475569;">Belum ada data servis.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 20px;">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase;">Detail Servis Terbaru</h2>
                <a class="button-link" href="{{ route('detail-servis.index') }}" style="color: #ccff00; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body">
                <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);"><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">ID</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Sparepart</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Subtotal</th></tr>
                    </thead>
                    <tbody style="color: #e2e8f0;">
                        @forelse ($recentDetailServis as $item)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                                <td style="padding: 12px 8px; font-weight: bold; color: #64748b;">#{{ $item->idServis }}</td>
                                <td style="padding: 12px 8px;">{{ $item->sparepart?->nama ?? '-' }} <span style="color: #64748b;">(x{{ $item->qty }})</span></td>
                                <td style="padding: 12px 8px; font-weight: 700;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align: center; padding: 30px; color: #475569;">Belum ada data detail servis.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection