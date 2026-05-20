@extends('layouts.main')

@section('title', 'Data Prodi')

@section('content')
    @php
        $sortUrl = fn (string $column) => route('prodi.index', array_filter([
            'search' => $search,
            'sort' => $column,
            'direction' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc',
        ], fn ($value) => filled($value)));
        $sortIndicator = fn (string $column) => $sort === $column ? strtoupper($direction) : '';
    @endphp

    <div class="topbar">
        <div>
            <h1>Data Prodi</h1>
            <p>Daftar semua program studi yang tersimpan.</p>
        </div>
        <a class="button primary" href="{{ route('prodi.create') }}">Tambah Prodi</a>
    </div>

    <section class="panel">
        <div class="table-tools">
            <form class="search-form" action="{{ route('prodi.index') }}" method="GET">
                <div class="field">
                    <label for="search">Cari Prodi</label>
                    <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Kode, nama, jenjang, fakultas">
                </div>
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="hidden" name="direction" value="{{ $direction }}">
                <button class="button primary" type="submit">Cari</button>
                @if ($search)
                    <a class="button secondary" href="{{ route('prodi.index') }}">Reset</a>
                @endif
            </form>
            <p>{{ $prodis->total() }} data ditemukan.</p>
        </div>

        @if ($prodis->count() === 0)
            <p class="empty">
                @if ($search)
                    Tidak ada prodi yang cocok dengan pencarian "{{ $search }}".
                @else
                    Belum ada data prodi tersimpan.
                @endif
            </p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th><a class="sort-link" href="{{ $sortUrl('kode_prodi') }}">Kode<span class="sort-indicator">{{ $sortIndicator('kode_prodi') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('nama_prodi') }}">Nama Prodi<span class="sort-indicator">{{ $sortIndicator('nama_prodi') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('jenjang') }}">Jenjang<span class="sort-indicator">{{ $sortIndicator('jenjang') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('fakultas') }}">Fakultas<span class="sort-indicator">{{ $sortIndicator('fakultas') }}</span></a></th>
                            <th><a class="sort-link" href="{{ $sortUrl('kepala_prodi') }}">Kepala Prodi<span class="sort-indicator">{{ $sortIndicator('kepala_prodi') }}</span></a></th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($prodis as $prodi)
                            <tr>
                                <td>{{ $prodi->kode_prodi }}</td>
                                <td>{{ $prodi->nama_prodi }}</td>
                                <td>{{ $prodi->jenjang }}</td>
                                <td>{{ $prodi->fakultas }}</td>
                                <td>{{ $prodi->kepala_prodi ?: '-' }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a class="button small neutral" href="{{ route('prodi.show', $prodi) }}">Detail</a>
                                        <a class="button small success" href="{{ route('prodi.edit', $prodi) }}">Edit</a>
                                        <form action="{{ route('prodi.destroy', $prodi) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data prodi ini?')">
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
                <span>Menampilkan {{ $prodis->firstItem() }}-{{ $prodis->lastItem() }} dari {{ $prodis->total() }} data</span>
                <div class="pagination-links">
                    @if ($prodis->onFirstPage())
                        <span class="button small secondary">Sebelumnya</span>
                    @else
                        <a class="button small secondary" href="{{ $prodis->previousPageUrl() }}">Sebelumnya</a>
                    @endif

                    <span class="pagination-current">Halaman {{ $prodis->currentPage() }} dari {{ $prodis->lastPage() }}</span>

                    @if ($prodis->hasMorePages())
                        <a class="button small secondary" href="{{ $prodis->nextPageUrl() }}">Berikutnya</a>
                    @else
                        <span class="button small secondary">Berikutnya</span>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endsection
