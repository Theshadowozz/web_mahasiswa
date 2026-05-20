@extends('layouts.main')

@section('title', 'Detail Prodi')

@section('content')
    <div class="topbar">
        <div>
            <h1>Detail Prodi</h1>
            <p>{{ $prodi->nama_prodi }}</p>
        </div>
        <div class="page-actions">
            <a class="button success" href="{{ route('prodi.edit', $prodi) }}">Edit</a>
            <a class="button secondary" href="{{ route('prodi.index') }}">Kembali</a>
        </div>
    </div>

    <section class="panel">
        <dl class="detail-list">
            <div><dt>Kode Prodi</dt><dd>{{ $prodi->kode_prodi }}</dd></div>
            <div><dt>Nama Prodi</dt><dd>{{ $prodi->nama_prodi }}</dd></div>
            <div><dt>Jenjang</dt><dd>{{ $prodi->jenjang }}</dd></div>
            <div><dt>Fakultas</dt><dd>{{ $prodi->fakultas }}</dd></div>
            <div><dt>Kepala Prodi</dt><dd>{{ $prodi->kepala_prodi ?: '-' }}</dd></div>
        </dl>
    </section>
@endsection
