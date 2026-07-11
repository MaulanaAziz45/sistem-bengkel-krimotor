@extends('layouts.admin')

@section('title', 'Sparepart')

@section('toolbar')
    <form method="GET" action="{{ route('sparepart.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;width:100%;max-width:520px;">
        <input
            type="search"
            name="search"
            value="{{ $search ?? '' }}"
            placeholder="Cari nama atau kategori"
            style="flex:1;min-width:220px;padding:12px 14px;border-radius:14px;border:1px solid var(--border);background:white;color:var(--text);">
        <button type="submit" class="button-secondary">Cari</button>
        @if(!empty($search))
            <a class="button-secondary" href="{{ route('sparepart.index') }}">Reset</a>
        @endif
    </form>
    <a class="button" href="{{ route('sparepart.create') }}">Tambah Sparepart</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Daftar Sparepart</h2>
                <p class="muted" style="margin:6px 0 0;">Kelola data sparepart dalam bentuk tabel yang lebih mudah dipahami.</p>
            </div>
            <span class="badge">{{ $sparepart->count() }} data</span>
        </div>
        <div class="panel-body">
            <div style="overflow-x:auto;border:1px solid var(--border);border-radius:20px;">
                <table class="data-table" style="min-width:820px;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sparepart as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div style="display:grid;gap:4px;">
                                        <strong>{{ $item->nama }}</strong>
                                        <span class="muted" style="font-size:13px;">Sparepart bengkel</span>
                                    </div>
                                </td>
                                <td>{{ $item->kategori }}</td>
                                <td>
                                    <span style="display:inline-flex;align-items:center;padding:7px 11px;border-radius:999px;font-size:12px;font-weight:800;{{ $item->stok >= 10 ? 'background:#ecfdf3;color:#166534;' : 'background:#fef2f2;color:#991b1b;' }}">
                                        {{ $item->stok }} {{ $item->stok >= 10 ? 'aman' : 'sedikit' }}
                                    </span>
                                </td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>
                                    <div class="actions-inline">
                                        <a class="button-secondary" href="{{ route('sparepart.show', $item->idSparepart) }}">Detail</a>
                                        <a class="button-secondary" href="{{ route('sparepart.edit', $item->idSparepart) }}">Edit</a>
                                        <form action="{{ route('sparepart.destroy', $item->idSparepart) }}" method="POST" onsubmit="return confirm('Hapus data sparepart ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="button-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="empty-state">Belum ada data sparepart.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
