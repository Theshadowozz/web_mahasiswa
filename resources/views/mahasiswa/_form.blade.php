@php
    $programStudis = ['Teknik Informatika', 'Sistem Informasi', 'Teknologi Rekayasa Perangkat Lunak', 'Manajemen Informatika'];
@endphp

<div class="form-grid">
    <div class="field">
        <label for="nim">NIM</label>
        <input id="nim" name="nim" type="text" value="{{ old('nim', $mahasiswa?->nim) }}" required>
        @error('nim')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="nama">Nama Lengkap</label>
        <input id="nama" name="nama" type="text" value="{{ old('nama', $mahasiswa?->nama) }}" required>
        @error('nama')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $mahasiswa?->email) }}" required>
        @error('email')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="no_hp">Nomor HP</label>
        <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $mahasiswa?->no_hp) }}" required>
        @error('no_hp')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="program_studi">Program Studi</label>
        <select id="program_studi" name="program_studi" required>
            <option value="">Pilih program studi</option>
            @foreach ($programStudis as $programStudi)
                <option value="{{ $programStudi }}" @selected(old('program_studi', $mahasiswa?->program_studi) === $programStudi)>
                    {{ $programStudi }}
                </option>
            @endforeach
        </select>
        @error('program_studi')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="semester">Semester</label>
        <input id="semester" name="semester" type="number" min="1" max="14" value="{{ old('semester', $mahasiswa?->semester) }}" required>
        @error('semester')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field full">
        <label for="jenis_kelamin">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="">Pilih jenis kelamin</option>
            <option value="Laki-laki" @selected(old('jenis_kelamin', $mahasiswa?->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
            <option value="Perempuan" @selected(old('jenis_kelamin', $mahasiswa?->jenis_kelamin) === 'Perempuan')>Perempuan</option>
        </select>
        @error('jenis_kelamin')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field full">
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" required>{{ old('alamat', $mahasiswa?->alamat) }}</textarea>
        @error('alamat')
            <span class="error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-actions">
    <button class="button primary" type="submit">{{ $submitLabel }}</button>
    <a class="button secondary" href="{{ route('mahasiswa.index') }}">Batal</a>
</div>
