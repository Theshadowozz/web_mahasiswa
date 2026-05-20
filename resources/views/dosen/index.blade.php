@extends('layouts.main')

@section('title', 'Data Dosen')

@section('content')
    @php
        $sortUrl = fn (string $column) => route('dosen.index', array_filter([
            'search' => $search,
            'sort' => $column,
            'direction' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc',
        ], fn ($value) => filled($value)));
        $sortIndicator = fn (string $column) => $sort === $column ? strtoupper($direction) : '';
    @endphp

    <div class="topbar">
        <div>
            <h1>Data Dosen</h1>
            <p>Daftar semua dosen yang tersimpan.</p>
        </div>
        <a class="button primary" href="{{ route('dosen.create') }}">Tambah Dosen</a>
    </div>

    <section class="panel">
        <div class="table-tools">
            <form class="search-form" action="{{ route('dosen.index') }}" method="GET">
                <div class="field">
                    <label for="search">Cari Dosen</label>
                    <input id="search" name="search" type="search" value="{{ $search }}" placeholder="NIDN, nama, email, prodi">
                </div>
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="hidden" name="direction" value="{{ $direction }}">
                <button class="button primary" type="submit">Cari</button>
                @if ($search)
                    <a class="button secondary" href="{{ route('dosen.index') }}">Reset</a>
                @endif
            </form>
            <p>{{ $dosens->total() }} data ditemukan.</p>
        </div>

        @if ($dosens->count() === 0)
            <p class="empty">
                @if ($search)
                    Tidak ada dosen yang cocok dengan pencarian "{{ $search }}".
                @else
                    Belum ada data dosen tersimpan.
                @endif
            </p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th><a class="sort-link" href="{{ $sortUrl('nidn') }}">NIDN<span class="sort-indicator">{{ $sortIndicator('nidn') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('nama') }}">Nama<span class="sort-indicator">{{ $sortIndicator('nama') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('email') }}">Email<span class="sort-indicator">{{ $sortIndicator('email') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('program_studi') }}">Program Studi<span class="sort-indicator">{{ $sortIndicator('program_studi') }}</span></a></th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dosens as $dosen)
                            <tr>
                                <td>{{ $dosen->nidn }}</td>
                                <td>{{ $dosen->nama }}</td>
                                <td>{{ $dosen->email }}</td>
                                <td>{{ $dosen->program_studi }}</td>
                                <td>{{ $dosen->no_hp }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a class="button small neutral" href="{{ route('dosen.show', $dosen) }}">Detail</a>
                                        <a class="button small success" href="{{ route('dosen.edit', $dosen) }}">Edit</a>
                                        <form action="{{ route('dosen.destroy', $dosen) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data dosen ini?')">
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
                <span>Menampilkan {{ $dosens->firstItem() }}-{{ $dosens->lastItem() }} dari {{ $dosens->total() }} data</span>
                <div class="pagination-links">
                    @if ($dosens->onFirstPage())
                        <span class="button small secondary">Sebelumnya</span>
                    @else
                        <a class="button small secondary" href="{{ $dosens->previousPageUrl() }}">Sebelumnya</a>
                    @endif

                    <span class="pagination-current">Halaman {{ $dosens->currentPage() }} dari {{ $dosens->lastPage() }}</span>

                    @if ($dosens->hasMorePages())
                        <a class="button small secondary" href="{{ $dosens->nextPageUrl() }}">Berikutnya</a>
                    @else
                        <span class="button small secondary">Berikutnya</span>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endsection
