@extends('layouts.admin')

@section('title', 'Data Kendaraan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button" href="{{ route('kendaraan.create') }}">Tambah Kendaraan</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Daftar Kendaraan</h2>
                <p class="muted" style="margin:6px 0 0;">Relasi kendaraan ke pelanggan tersimpan di tabel ini.</p>
            </div>
            <span class="badge">{{ $kendaraan->count() }} data</span>
        </div>
        <div class="panel-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>No Polisi</th>
                        <th>Pelanggan</th>
                        <th>Unit</th>
                        <th>Tahun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kendaraan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->noPolisi }}</td>
                            <td>{{ $item->pelanggan?->nama ?? '-' }}</td>
                            <td>{{ $item->merk }} {{ $item->tipe }}</td>
                            <td>{{ $item->tahun }}</td>
                            <td>
                                <div class="actions-inline">
                                    <a class="button-secondary" href="{{ route('kendaraan.show', $item->idKendaraan) }}">Detail</a>
                                    <a class="button-secondary" href="{{ route('kendaraan.edit', $item->idKendaraan) }}">Edit</a>
                                    <form action="{{ route('kendaraan.destroy', $item->idKendaraan) }}" method="POST" onsubmit="return confirm('Hapus data kendaraan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty-state">Belum ada data kendaraan.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
