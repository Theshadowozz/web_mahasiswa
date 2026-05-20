@php
    $jenjangs = ['D3', 'D4', 'S1', 'S2', 'S3'];
@endphp

<div class="form-grid">
    <div class="field">
        <label for="kode_prodi">Kode Prodi</label>
        <input id="kode_prodi" name="kode_prodi" type="text" value="{{ old('kode_prodi', $prodi?->kode_prodi) }}" required>
        @error('kode_prodi')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="nama_prodi">Nama Prodi</label>
        <input id="nama_prodi" name="nama_prodi" type="text" value="{{ old('nama_prodi', $prodi?->nama_prodi) }}" required>
        @error('nama_prodi')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="jenjang">Jenjang</label>
        <select id="jenjang" name="jenjang" required>
            <option value="">Pilih jenjang</option>
            @foreach ($jenjangs as $jenjang)
                <option value="{{ $jenjang }}" @selected(old('jenjang', $prodi?->jenjang) === $jenjang)>{{ $jenjang }}</option>
            @endforeach
        </select>
        @error('jenjang')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="fakultas">Fakultas</label>
        <input id="fakultas" name="fakultas" type="text" value="{{ old('fakultas', $prodi?->fakultas) }}" required>
        @error('fakultas')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field full">
        <label for="kepala_prodi">Kepala Prodi</label>
        <input id="kepala_prodi" name="kepala_prodi" type="text" value="{{ old('kepala_prodi', $prodi?->kepala_prodi) }}">
        @error('kepala_prodi')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-actions">
    <button class="button primary" type="submit">{{ $submitLabel }}</button>
    <a class="button secondary" href="{{ route('prodi.index') }}">Batal</a>
</div>
