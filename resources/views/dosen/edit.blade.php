@extends('layouts.main')

@section('title', 'Edit Dosen')

@section('content')
    <div class="topbar">
        <div>
            <h1>Edit Dosen</h1>
            <p>Perbarui data {{ $dosen->nama }}.</p>
        </div>
        <a class="button secondary" href="{{ route('dosen.index') }}">Kembali</a>
    </div>

    <section class="panel">
        <form action="{{ route('dosen.update', $dosen) }}" method="POST">
            @csrf
            @method('PUT')
            @include('dosen._form', [
                'dosen' => $dosen,
                'submitLabel' => 'Update Dosen',
            ])
        </form>
    </section>
@endsection
