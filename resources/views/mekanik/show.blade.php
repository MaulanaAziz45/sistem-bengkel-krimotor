@extends('layouts.admin')

@section('title', 'Detail Mekanik')
@section('eyebrow', 'Master Data')

@section('toolbar')
    <a class="button-secondary" href="{{ route('mekanik.index') }}">Kembali</a>
    <a class="button" href="{{ route('mekanik.edit', $mekanik->idMekanik) }}">Edit Data</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 style="margin:0;">{{ $mekanik->nama }}</h2>
                <p class="muted" style="margin:6px 0 0;">{{ $mekanik->keahlian }}</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="data-grid">
                <div class="stat-card"><span>No HP</span><strong style="font-size:18px;">{{ $mekanik->noHP }}</strong></div>
            </div>
        </div>
    </section>
@endsection
