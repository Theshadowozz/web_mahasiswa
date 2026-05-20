@extends('layouts.main')

@section('title', 'Data Mahasiswa')

@section('content')
    @php
        $sortUrl = fn (string $column) => route('mahasiswa.index', array_filter([
            'search' => $search,
            'sort' => $column,
            'direction' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc',
        ], fn ($value) => filled($value)));
        $sortIndicator = fn (string $column) => $sort === $column ? strtoupper($direction) : '';
    @endphp

    <div class="topbar">
        <div>
            <h1>Data Mahasiswa</h1>
            <p>Daftar semua mahasiswa yang tersimpan.</p>
        </div>
        <a class="button primary" href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa</a>
    </div>

    <section class="panel">
        <div class="table-tools">
            <form class="search-form" action="{{ route('mahasiswa.index') }}" method="GET">
                <div class="field">
                    <label for="search">Cari Mahasiswa</label>
                    <input id="search" name="search" type="search" value="{{ $search }}" placeholder="NIM, nama, email, prodi">
                </div>
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="hidden" name="direction" value="{{ $direction }}">
                <button class="button primary" type="submit">Cari</button>
                @if ($search)
                    <a class="button secondary" href="{{ route('mahasiswa.index') }}">Reset</a>
                @endif
            </form>
            <p>{{ $mahasiswas->total() }} data ditemukan.</p>
        </div>

        @if ($mahasiswas->count() === 0)
            <p class="empty">
                @if ($search)
                    Tidak ada mahasiswa yang cocok dengan pencarian "{{ $search }}".
                @else
                    Belum ada data mahasiswa tersimpan.
                @endif
            </p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th><a class="sort-link" href="{{ $sortUrl('nim') }}">NIM<span class="sort-indicator">{{ $sortIndicator('nim') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('nama') }}">Nama<span class="sort-indicator">{{ $sortIndicator('nama') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('email') }}">Email<span class="sort-indicator">{{ $sortIndicator('email') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('program_studi') }}">Program Studi<span class="sort-indicator">{{ $sortIndicator('program_studi') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('semester') }}">Semester<span class="sort-indicator">{{ $sortIndicator('semester') }}</span></a></th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mahasiswas as $mahasiswa)
                            <tr>
                                <td>{{ $mahasiswa->nim }}</td>
                                <td>{{ $mahasiswa->nama }}</td>
                                <td>{{ $mahasiswa->email }}</td>
                                <td>{{ $mahasiswa->program_studi }}</td>
                                <td>{{ $mahasiswa->semester }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a class="button small neutral" href="{{ route('mahasiswa.show', $mahasiswa) }}">Detail</a>
                                        <a class="button small success" href="{{ route('mahasiswa.edit', $mahasiswa) }}">Edit</a>
                                        <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button small danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <span>Menampilkan {{ $mahasiswas->firstItem() }}-{{ $mahasiswas->lastItem() }} dari {{ $mahasiswas->total() }} data</span>
                <div class="pagination-links">
                    @if ($mahasiswas->onFirstPage())
                        <span class="button small secondary">Sebelumnya</span>
                    @else
                        <a class="button small secondary" href="{{ $mahasiswas->previousPageUrl() }}">Sebelumnya</a>
                    @endif

                    <span class="pagination-current">Halaman {{ $mahasiswas->currentPage() }} dari {{ $mahasiswas->lastPage() }}</span>

                    @if ($mahasiswas->hasMorePages())
                        <a class="button small secondary" href="{{ $mahasiswas->nextPageUrl() }}">Berikutnya</a>
                    @else
                        <span class="button small secondary">Berikutnya</span>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endsection
