@php
    $programStudis = ['Teknik Informatika', 'Sistem Informasi', 'Teknologi Rekayasa Perangkat Lunak', 'Manajemen Informatika'];
@endphp

<div class="form-grid">
    <div class="field">
        <label for="nidn">NIDN</label>
        <input id="nidn" name="nidn" type="text" value="{{ old('nidn', $dosen?->nidn) }}" required>
        @error('nidn')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="nama">Nama Lengkap</label>
        <input id="nama" name="nama" type="text" value="{{ old('nama', $dosen?->nama) }}" required>
        @error('nama')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $dosen?->email) }}" required>
        @error('email')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="no_hp">Nomor HP</label>
        <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $dosen?->no_hp) }}" required>
        @error('no_hp')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field full">
        <label for="program_studi">Program Studi</label>
        <select id="program_studi" name="program_studi" required>
            <option value="">Pilih program studi</option>
            @foreach ($programStudis as $programStudi)
                <option value="{{ $programStudi }}" @selected(old('program_studi', $dosen?->program_studi) === $programStudi)>
                    {{ $programStudi }}
                </option>
            @endforeach
        </select>
        @error('program_studi')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field full">
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" required>{{ old('alamat', $dosen?->alamat) }}</textarea>
        @error('alamat')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-actions">
    <button class="button primary" type="submit">{{ $submitLabel }}</button>
    <a class="button secondary" href="{{ route('dosen.index') }}">Batal</a>
</div>
