@extends('layouts.main')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <div class="topbar">
        <div>
            <h1>Tambah Mahasiswa</h1>
            <p>Isi data mahasiswa baru.</p>
        </div>
        <a class="button secondary" href="{{ route('mahasiswa.index') }}">Kembali</a>
    </div>

    <section class="panel">
        <form action="{{ route('mahasiswa.store') }}" method="POST">
            @csrf
            @include('mahasiswa._form', [
                'mahasiswa' => null,
                'submitLabel' => 'Simpan Mahasiswa',
            ])
        </form>
    </section>
@endsection
