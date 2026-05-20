@extends('layouts.main')

@section('title', 'Tambah Dosen')

@section('content')
    <div class="topbar">
        <div>
            <h1>Tambah Dosen</h1>
            <p>Isi data dosen baru.</p>
        </div>
        <a class="button secondary" href="{{ route('dosen.index') }}">Kembali</a>
    </div>

    <section class="panel">
        <form action="{{ route('dosen.store') }}" method="POST">
            @csrf
            @include('dosen._form', [
                'dosen' => null,
                'submitLabel' => 'Simpan Dosen',
            ])
        </form>
    </section>
@endsection
