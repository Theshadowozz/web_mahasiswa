@extends('layouts.main')

@section('title', 'Tambah Prodi')

@section('content')
    <div class="topbar">
        <div>
            <h1>Tambah Prodi</h1>
            <p>Isi data program studi baru.</p>
        </div>
        <a class="button secondary" href="{{ route('prodi.index') }}">Kembali</a>
    </div>

    <section class="panel">
        <form action="{{ route('prodi.store') }}" method="POST">
            @csrf
            @include('prodi._form', [
                'prodi' => null,
                'submitLabel' => 'Simpan Prodi',
            ])
        </form>
    </section>
@endsection
