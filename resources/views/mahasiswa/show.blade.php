@extends('layouts.main')

@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="topbar">
        <div>
            <h1>Detail Mahasiswa</h1>
            <p>{{ $mahasiswa->nama }}</p>
        </div>
        <div class="page-actions">
            <a class="button success" href="{{ route('mahasiswa.edit', $mahasiswa) }}">Edit</a>
            <a class="button secondary" href="{{ route('mahasiswa.index') }}">Kembali</a>
        </div>
    </div>

    <section class="panel">
        <dl class="detail-list">
            <div><dt>NIM</dt><dd>{{ $mahasiswa->nim }}</dd></div>
            <div><dt>Nama</dt><dd>{{ $mahasiswa->nama }}</dd></div>
            <div><dt>Email</dt><dd>{{ $mahasiswa->email }}</dd></div>
            <div><dt>Program Studi</dt><dd>{{ $mahasiswa->program_studi }}</dd></div>
            <div><dt>Semester</dt><dd>{{ $mahasiswa->semester }}</dd></div>
            <div><dt>Jenis Kelamin</dt><dd>{{ $mahasiswa->jenis_kelamin }}</dd></div>
            <div><dt>No HP</dt><dd>{{ $mahasiswa->no_hp }}</dd></div>
            <div><dt>Alamat</dt><dd>{{ $mahasiswa->alamat }}</dd></div>
        </dl>
    </section>
@endsection
