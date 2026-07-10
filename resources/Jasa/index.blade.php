@extends('layouts.admin')

@section('content')

<div class="container">

    <h2>Data Jasa</h2>

    <a href="{{ route('jasa.create') }}" class="btn btn-primary mb-3">
        + Tambah Jasa
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Jasa</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($jasas as $jasa)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $jasa->kode }}</td>

                <td>{{ $jasa->nama_jasa }}</td>

                <td>{{ $jasa->kategori }}</td>

                <td>Rp {{ number_format($jasa->harga,0,',','.') }}</td>

                <td>

                    <a href="{{ route('jasa.show',$jasa->id) }}"
                        class="btn btn-info btn-sm">
                        Detail
                    </a>

                    <a href="{{ route('jasa.edit',$jasa->id) }}"
                        class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form
                        action="{{ route('jasa.destroy',$jasa->id) }}"
                        method="POST"
                        style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Hapus data?')"
                            class="btn btn-danger btn-sm">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6" align="center">

                    Belum ada data jasa

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection