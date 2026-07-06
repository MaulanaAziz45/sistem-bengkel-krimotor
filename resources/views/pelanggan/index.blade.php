@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button" href="{{ route('pelanggan.create') }}">Tambah Pelanggan</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Daftar Pelanggan</h2>
                <p class="muted" style="margin:6px 0 0;">Kelola data pelanggan yang terhubung ke kendaraan.</p>
            </div>
            <span class="badge">{{ $pelanggan->count() }} data</span>
        </div>

        <div class="panel-body">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->noHP }}</td>
                            <td>
                                <div class="actions-inline">
                                    <a class="button-secondary" href="{{ route('pelanggan.show', $item->idPelanggan) }}">Detail</a>
                                    <a class="button-secondary" href="{{ route('pelanggan.edit', $item->idPelanggan) }}">Edit</a>
                                    <form action="{{ route('pelanggan.destroy', $item->idPelanggan) }}" method="POST" onsubmit="return confirm('Hapus data pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="empty-state">Belum ada data pelanggan.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
