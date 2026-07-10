@extends('layouts.admin')

@section('content')

<div class="container">

<h2>Tambah Jasa</h2>

<form action="{{ route('jasa.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Kode</label>
<input type="text" name="kode" class="form-control">
</div>

<div class="mb-3">
<label>Nama Jasa</label>
<input type="text" name="nama_jasa" class="form-control">
</div>

<div class="mb-3">
<label>Kategori</label>

<select name="kategori" class="form-control">

<option>Servis Ringan</option>

<option>Servis Berat</option>

<option>Perawatan</option>

<option>Pemasangan</option>

<option>Lainnya</option>

</select>

</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" name="harga" class="form-control">
</div>

<div class="mb-3">
<label>Keterangan</label>
<textarea
name="keterangan"
class="form-control"></textarea>
</div>

<button class="btn btn-success">
Simpan
</button>

<a href="{{ route('jasa.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

@endsection