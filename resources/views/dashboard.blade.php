@extends('layouts.admin')

@section('title', 'Dashboard Bengkel Krimotor')
@section('eyebrow', 'Pusat Kendali Admin')

@section('toolbar')
    <div style="display: flex; gap: 12px; align-items: center;">
        <a class="button-secondary" href="{{ route('pelanggan.index') }}" 
           style="background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 12px; padding: 10px 20px; font-weight: 700; text-decoration: none; font-size: 13px; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 0.05em;"
           onmouseover="this.style.background='#38bdf8'; this.style.color='#000000'; this.style.boxShadow='0 0 15px rgba(56, 189, 248, 0.4)';" 
           onmouseout="this.style.background='rgba(56, 189, 248, 0.1)'; this.style.color='#38bdf8'; this.style.boxShadow='none';">
           Kelola Data
        </a>
        
        <a class="button" href="{{ route('servis.create') }}" 
           style="background: #ccff00; color: #000000; border-radius: 12px; padding: 10px 20px; font-weight: 800; text-decoration: none; font-size: 13px; box-shadow: 0 0 15px rgba(204, 255, 0, 0.4); transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 0.05em;"
           onmouseover="this.style.background='#b5ff00'; this.style.boxShadow='0 0 20px rgba(204, 255, 0, 0.6)';" 
           onmouseout="this.style.background='#ccff00'; this.style.boxShadow='0 0 15px rgba(204, 255, 0, 0.4)';">
           Buat Servis
        </a>
    </div>
@endsection

@section('content')
    <style>
        /* Palet Neon untuk Nilai Statistik */
        .stat-value-pelanggan { color: #38bdf8; text-shadow: 0 0 12px rgba(56, 189, 248, 0.3); }
        .stat-value-kendaraan { color: #a855f7; text-shadow: 0 0 12px rgba(168, 85, 247, 0.3); }
        .stat-value-mekanik { color: #ccff00; text-shadow: 0 0 12px rgba(204, 255, 0, 0.3); }
        .stat-value-sparepart { color: #f97316; text-shadow: 0 0 12px rgba(249, 115, 22, 0.3); }
        .stat-value-servis { color: #00e5ff; text-shadow: 0 0 12px rgba(0, 229, 255, 0.3); }
        .stat-value-detail { color: #ec4899; text-shadow: 0 0 12px rgba(236, 72, 153, 0.3); }
        
        .text-neon-yellow { color: #ccff00 !important; }
        .text-neon-cyan { color: #00e5ff !important; }
        .text-stok-aman { color: #e2e8f0; }
        .text-stok-kritis { color: #ff4a4a; background: rgba(255, 74, 74, 0.15); padding: 2px 6px; border-radius: 4px; }

        /* Desain Animasi Naik untuk Kartu Statistik */
        .stat-card-interactive {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .stat-card-interactive:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px -5px rgba(0,0,0,0.6) !important;
        }

        /* Tombol Fitur Akses Cepat Berwarna Semarak */
        .btn-feature {
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
        }
        .btn-pelanggan { background: rgba(56, 189, 248, 0.08); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); }
        .btn-pelanggan:hover { background: #38bdf8 !important; color: #000000 !important; box-shadow: 0 0 15px rgba(56, 189, 248, 0.4); }

        .btn-kendaraan { background: rgba(168, 85, 247, 0.08); color: #a855f7; border: 1px solid rgba(168, 85, 247, 0.2); }
        .btn-kendaraan:hover { background: #a855f7 !important; color: #ffffff !important; box-shadow: 0 0 15px rgba(168, 85, 247, 0.4); }

        .btn-mekanik { background: rgba(204, 255, 0, 0.08); color: #ccff00; border: 1px solid rgba(204, 255, 0, 0.2); }
        .btn-mekanik:hover { background: #ccff00 !important; color: #000000 !important; box-shadow: 0 0 15px rgba(204, 255, 0, 0.4); }

        .btn-sparepart { background: rgba(249, 115, 22, 0.08); color: #f97316; border: 1px solid rgba(249, 115, 22, 0.2); }
        .btn-sparepart:hover { background: #f97316 !important; color: #ffffff !important; box-shadow: 0 0 15px rgba(249, 115, 22, 0.4); }

        .btn-servis { background: rgba(0, 229, 255, 0.08); color: #00e5ff; border: 1px solid rgba(0, 229, 255, 0.2); }
        .btn-servis:hover { background: #00e5ff !important; color: #000000 !important; box-shadow: 0 0 15px rgba(0, 229, 255, 0.4); }

        .btn-detail { background: rgba(236, 72, 153, 0.08); color: #ec4899; border: 1px solid rgba(236, 72, 153, 0.2); }
        .btn-detail:hover { background: #ec4899 !important; color: #ffffff !important; box-shadow: 0 0 15px rgba(236, 72, 153, 0.4); }

        .table-container { width: 100%; overflow-x: auto; }
    </style>

    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 16px; margin-bottom: 24px;">
        @foreach([
            ['label' => 'Pelanggan', 'value' => $stats['pelanggan'], 'class' => 'stat-value-pelanggan', 'border' => 'rgba(56, 189, 248, 0.15)', 'bg' => 'linear-gradient(135deg, #0f172a, #0c2336)'],
            ['label' => 'Kendaraan', 'value' => $stats['kendaraan'], 'class' => 'stat-value-kendaraan', 'border' => 'rgba(168, 85, 247, 0.15)', 'bg' => 'linear-gradient(135deg, #0f172a, #1a102f)'],
            ['label' => 'Mekanik', 'value' => $stats['mekanik'], 'class' => 'stat-value-mekanik', 'border' => 'rgba(204, 255, 0, 0.15)', 'bg' => 'linear-gradient(135deg, #0f172a, #162404)'],
            ['label' => 'Sparepart', 'value' => $stats['sparepart'], 'class' => 'stat-value-sparepart', 'border' => 'rgba(249, 115, 22, 0.15)', 'bg' => 'linear-gradient(135deg, #0f172a, #241307)'],
            ['label' => 'Servis', 'value' => $stats['servis'], 'class' => 'stat-value-servis', 'border' => 'rgba(0, 229, 255, 0.15)', 'bg' => 'linear-gradient(135deg, #0f172a, #052428)'],
            ['label' => 'Detail Servis', 'value' => $stats['detailServis'], 'class' => 'stat-value-detail', 'border' => 'rgba(236, 72, 153, 0.15)', 'bg' => 'linear-gradient(135deg, #0f172a, #240a18)']
        ] as $stat)
        <div class="stat-card stat-card-interactive" style="background: {{ $stat['bg'] }}; border: 1px solid {{ $stat['border'] }}; border-radius: 20px; padding: 22px 20px; text-align: left; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.5);">
            <span style="color: #94a3b8; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; display: block; margin-bottom: 8px;">{{ $stat['label'] }}</span>
            <strong class="{{ $stat['class'] }}" style="font-size: 34px; font-weight: 900; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $stat['value'] }}</strong>
        </div>
        @endforeach
    </div>

    <div class="data-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">
        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 24px;">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                <div>
                    <h2 style="margin: 0; color: #ffffff; font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.02em;">Akses Cepat Fitur</h2>
                    <p class="muted" style="margin: 6px 0 0; color: #64748b; font-size: 13px;">Kelola langsung data spesifik pusat kendali modul.</p>
                </div>
                <span class="badge" style="background: rgba(0, 229, 255, 0.1); color: #00e5ff; border: 1px solid rgba(0, 229, 255, 0.2); padding: 4px 12px; font-size: 11px; font-weight: 800; border-radius: 20px; letter-spacing: 0.05em;">READY</span>
            </div>
            <div class="panel-body">
                <div class="actions-inline" style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <a class="btn-feature btn-pelanggan" href="{{ route('pelanggan.index') }}">Pelanggan</a>
                    <a class="btn-feature btn-kendaraan" href="{{ route('kendaraan.index') }}">Kendaraan</a>
                    <a class="btn-feature btn-mekanik" href="{{ route('mekanik.index') }}">Mekanik</a>
                    <a class="btn-feature btn-sparepart" href="{{ route('sparepart.index') }}">Sparepart</a>
                    <a class="btn-feature btn-servis" href="{{ route('servis.index') }}">Servis</a>
                    <a class="btn-feature btn-detail" href="{{ route('detail-servis.index') }}">Detail Servis</a>
                </div>
            </div>
        </section>

        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 24px;">
            <div class="panel-header" style="margin-bottom: 16px;">
                <h2 style="margin: 0; color: #ffffff; font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.02em;">Catatan Operasional</h2>
                <p class="muted" style="margin: 6px 0 0; color: #64748b; font-size: 13px;">Status integrasi arsitektur database mekanis Krimotor.</p>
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
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase; border-left: 3px solid #38bdf8; padding-left: 8px;">Pelanggan Terbaru</h2>
                <a class="button-link" href="{{ route('pelanggan.index') }}" style="color: #38bdf8; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body table-container">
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
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase; border-left: 3px solid #a855f7; padding-left: 8px;">Kendaraan Terbaru</h2>
                <a class="button-link" href="{{ route('kendaraan.index') }}" style="color: #a855f7; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body table-container">
                <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);"><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">No Polisi</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Pelanggan</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Unit</th></tr>
                    </thead>
                    <tbody style="color: #e2e8f0;">
                        @forelse ($recentKendaraan as $item)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                                <td style="padding: 12px 8px;"><span style="background: rgba(168, 85, 247, 0.1); color: #c084fc; padding: 3px 8px; border-radius: 6px; font-family: monospace; font-weight: 700; border: 1px solid rgba(168, 85, 247, 0.2);">{{ $item->noPolisi }}</span></td>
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
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase; border-left: 3px solid #ccff00; padding-left: 8px;">Mekanik Terbaru</h2>
                <a class="button-link" href="{{ route('mekanik.index') }}" style="color: #ccff00; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body table-container">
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
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase; border-left: 3px solid #f97316; padding-left: 8px;">Sparepart Terbaru</h2>
                <a class="button-link" href="{{ route('sparepart.index') }}" style="color: #f97316; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body table-container">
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
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase; border-left: 3px solid #00e5ff; padding-left: 8px;">Servis Terbaru</h2>
                <a class="button-link" href="{{ route('servis.index') }}" style="color: #00e5ff; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body table-container">
                <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);"><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Tanggal</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Kendaraan</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Total</th></tr>
                    </thead>
                    <tbody style="color: #e2e8f0;">
                        @forelse ($recentServis as $item)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                                <td style="padding: 12px 8px; color: #94a3b8;">{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                <td style="padding: 12px 8px; font-family: monospace;">{{ $item->kendaraan?->noPolisi ?? '-' }}</td>
                                <td class="text-neon-cyan" style="padding: 12px 8px; font-weight: 800;">Rp {{ number_format($item->totalBiaya, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align: center; padding: 30px; color: #475569;">Belum ada data servis.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 20px;">
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 800; text-transform: uppercase; border-left: 3px solid #ec4899; padding-left: 8px;">Detail Servis Terbaru</h2>
                <a class="button-link" href="{{ route('detail-servis.index') }}" style="color: #ec4899; font-size: 12px; font-weight: 700; text-decoration: none;">Lihat semua →</a>
            </div>
            <div class="panel-body table-container">
                <table class="data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);"><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">ID</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Sparepart</th><th style="color: #64748b; padding: 10px 8px; font-weight: 700;">Subtotal</th></tr>
                    </thead>
                    <tbody style="color: #e2e8f0;">
                        @forelse ($recentDetailServis as $item)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                                <td style="padding: 12px 8px; font-weight: bold; color: #64748b;">#{{ $item->idServis }}</td>
                                <td style="padding: 12px 8px;">{{ $item->sparepart?->nama ?? '-' }} <span style="color: #64748b;">(x{{ $item->qty }})</span></td>
                                <td style="padding: 12px 8px; font-weight: 700; color: #f43f5e;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align: center; padding: 30px; color: #475569;">Belum ada data detail servis.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection