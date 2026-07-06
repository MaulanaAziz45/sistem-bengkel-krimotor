@extends('layouts.admin')

@section('title', 'Data Sparepart')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button" href="{{ route('sparepart.create') }}">Tambah Sparepart</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Daftar Sparepart</h2>
                <p class="muted" style="margin:6px 0 0;">Kelola stok dan harga sparepart bengkel.</p>
            </div>
            <span class="badge">{{ $sparepart->count() }} data</span>
        </div>
        <div class="panel-body">
            <table class="data-table">
                <thead>
                    <tr><th>#</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($sparepart as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>{{ $item->stok }}</td>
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
    </section>
@endsection
