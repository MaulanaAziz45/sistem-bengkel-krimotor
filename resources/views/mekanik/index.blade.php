@extends('layouts.admin')

@section('title', 'Data Mekanik')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button" href="{{ route('mekanik.create') }}">Tambah Mekanik</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">Daftar Mekanik</h2>
                <p class="muted" style="margin:6px 0 0;">Kelola tenaga ahli yang menangani servis.</p>
            </div>
            <span class="badge">{{ $mekanik->count() }} data</span>
        </div>
        <div class="panel-body">
            <table class="data-table">
                <thead>
                    <tr><th>#</th><th>Nama</th><th>Keahlian</th><th>No HP</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($mekanik as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->keahlian }}</td>
                            <td>{{ $item->noHP }}</td>
                            <td>
                                <div class="actions-inline">
                                    <a class="button-secondary" href="{{ route('mekanik.show', $item->idMekanik) }}">Detail</a>
                                    <a class="button-secondary" href="{{ route('mekanik.edit', $item->idMekanik) }}">Edit</a>
                                    <form action="{{ route('mekanik.destroy', $item->idMekanik) }}" method="POST" onsubmit="return confirm('Hapus data mekanik ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="button-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-state">Belum ada data mekanik.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
