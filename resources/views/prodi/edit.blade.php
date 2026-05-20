@extends('layouts.main')

@section('title', 'Edit Prodi')

@section('content')
    <div class="topbar">
        <div>
            <h1>Edit Prodi</h1>
            <p>Perbarui data {{ $prodi->nama_prodi }}.</p>
        </div>
        <a class="button secondary" href="{{ route('prodi.index') }}">Kembali</a>
    </div>

    <section class="panel">
        <form action="{{ route('prodi.update', $prodi) }}" method="POST">
            @csrf
            @method('PUT')
            @include('prodi._form', [
                'prodi' => $prodi,
                'submitLabel' => 'Update Prodi',
            ])
        </form>
    </section>
@endsection
