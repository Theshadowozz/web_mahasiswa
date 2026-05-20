@extends('layouts.main')

@section('title', 'Detail Dosen')

@section('content')
    <div class="topbar">
        <div>
            <h1>Detail Dosen</h1>
            <p>{{ $dosen->nama }}</p>
        </div>
        <div class="page-actions">
            <a class="button success" href="{{ route('dosen.edit', $dosen) }}">Edit</a>
            <a class="button secondary" href="{{ route('dosen.index') }}">Kembali</a>
        </div>
    </div>

    <section class="panel">
        <dl class="detail-list">
            <div><dt>NIDN</dt><dd>{{ $dosen->nidn }}</dd></div>
            <div><dt>Nama</dt><dd>{{ $dosen->nama }}</dd></div>
            <div><dt>Email</dt><dd>{{ $dosen->email }}</dd></div>
            <div><dt>Program Studi</dt><dd>{{ $dosen->program_studi }}</dd></div>
            <div><dt>No HP</dt><dd>{{ $dosen->no_hp }}</dd></div>
            <div><dt>Alamat</dt><dd>{{ $dosen->alamat }}</dd></div>
        </dl>
    </section>
@endsection
