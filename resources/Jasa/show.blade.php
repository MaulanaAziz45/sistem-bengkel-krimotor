@extends('layouts.admin')

@section('content')

<div class="container">

<h2>Detail Jasa</h2>

<table class="table">

<tr>

<th>Kode</th>

<td>{{ $jasa->kode }}</td>

</tr>

<tr>

<th>Nama</th>

<td>{{ $jasa->nama_jasa }}</td>

</tr>

<tr>

<th>Kategori</th>

<td>{{ $jasa->kategori }}</td>

</tr>

<tr>

<th>Harga</th>

<td>Rp {{ number_format($jasa->harga,0,',','.') }}</td>

</tr>

<tr>

<th>Keterangan</th>

<td>{{ $jasa->keterangan }}</td>

</tr>

</table>

<a href="{{ route('jasa.index') }}" class="btn btn-secondary">
Kembali
</a>

</div>

@endsection