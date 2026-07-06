@extends('layouts.admin')

@section('title', 'Data Detail Servis')
@section('eyebrow', 'Transaksi')

@section('toolbar')
    <a class="button" href="{{ route('detail-servis.create') }}">Tambah Detail Servis</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Daftar Detail Servis</h2>
                <p class="muted" style="margin:6px 0 0;">Rincian sparepart yang dipakai pada servis.</p>
            </div>
            <span class="badge">{{ $detailServis->count() }} data</span>
        </div>
        <div class="panel-body">
            <table class="data-table">
                <thead>
                    <tr><th>#</th><th>Servis</th><th>Sparepart</th><th>Qty</th><th>Biaya Jasa</th><th>Subtotal</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($detailServis as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#{{ $item->servis?->idServis ?? $item->idServis }}</td>
                            <td>{{ $item->sparepart?->nama ?? '-' }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>Rp {{ number_format($item->biayaJasa, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td>
                                <div class="actions-inline">
                                    <a class="button-secondary" href="{{ route('detail-servis.show', $item->idDetail) }}">Detail</a>
                                    <a class="button-secondary" href="{{ route('detail-servis.edit', $item->idDetail) }}">Edit</a>
                                    <form action="{{ route('detail-servis.destroy', $item->idDetail) }}" method="POST" onsubmit="return confirm('Hapus data detail servis ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="button-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state">Belum ada data detail servis.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
