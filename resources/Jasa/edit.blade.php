@extends('layouts.admin')

@section('content')

<div class="container">

<h2>Edit Jasa</h2>

<form action="{{ route('jasa.update',$jasa->id) }}" method="POST">

@csrf
@method('PUT')

<input type="text" name="kode" value="{{ $jasa->kode }}" class="form-control mb-3">

<input type="text" name="nama_jasa" value="{{ $jasa->nama_jasa }}" class="form-control mb-3">

<input type="number" name="harga" value="{{ $jasa->harga }}" class="form-control mb-3">

<button class="btn btn-primary">Update</button>

</form>

</div>

@endsection