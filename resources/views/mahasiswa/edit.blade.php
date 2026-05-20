@extends('layouts.main')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="topbar">
        <div>
            <h1>Edit Mahasiswa</h1>
            <p>Perbarui data {{ $mahasiswa->nama }}.</p>
        </div>
        <a class="button secondary" href="{{ route('mahasiswa.index') }}">Kembali</a>
    </div>

    <section class="panel">
        <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST">
            @csrf
            @method('PUT')
            @include('mahasiswa._form', [
                'mahasiswa' => $mahasiswa,
                'submitLabel' => 'Update Mahasiswa',
            ])
        </form>
    </section>
@endsection
