@extends('layouts.admin')

@section('title', 'Data Servis')
@section('eyebrow', 'Transaksi')

@section('toolbar')
    <a class="button" href="{{ route('servis.create') }}">Tambah Servis</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Daftar Servis</h2>
                <p class="muted" style="margin:6px 0 0;">Data servis terhubung ke kendaraan dan mekanik.</p>
            </div>
            <span class="badge">{{ $servis->count() }} data</span>
        </div>
        <div class="panel-body">
            <table class="data-table">
                <thead>
                    <tr><th>#</th><th>Tanggal</th><th>Kendaraan</th><th>Mekanik</th><th>Keluhan</th><th>Total Biaya</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($servis as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                            <td>{{ $item->kendaraan?->noPolisi ?? '-' }}</td>
                            <td>{{ $item->mekanik?->nama ?? '-' }}</td>
                            <td>{{ $item->keluhan }}</td>
                            <td>Rp {{ number_format($item->totalBiaya, 0, ',', '.') }}</td>
                            <td>
                                <div class="actions-inline">
                                    <a class="button-secondary" href="{{ route('servis.show', $item->idServis) }}">Detail</a>
                                    <a class="button-secondary" href="{{ route('servis.edit', $item->idServis) }}">Edit</a>
                                    <form action="{{ route('servis.destroy', $item->idServis) }}" method="POST" onsubmit="return confirm('Hapus data servis ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="button-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><div class="empty-state">Belum ada data servis.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
