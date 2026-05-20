# Sistem Akademik Laravel

Aplikasi ini adalah sistem akademik sederhana berbasis Laravel untuk mengelola data mahasiswa, dosen, dan program studi. Setiap modul memiliki fitur CRUD, halaman detail, pencarian, pengurutan kolom, pagination, dan navigasi utama antar halaman.

## Fitur

- CRUD Mahasiswa: tambah, lihat daftar, detail, edit, dan hapus.
- CRUD Dosen: tambah, lihat daftar, detail, edit, dan hapus.
- CRUD Prodi: tambah, lihat daftar, detail, edit, dan hapus.
- Navbar untuk berpindah antara halaman Mahasiswa, Dosen, dan Prodi.
- Search server-side pada setiap tabel.
- Sort server-side melalui header kolom tabel.
- Pagination server-side, 15 data per halaman.
- Seeder akademik realistis:
  - 4 program studi.
  - 30 dosen.
  - 360 mahasiswa.

## Struktur Data

### Mahasiswa

Kolom utama: `nim`, `nama`, `email`, `program_studi`, `semester`, `jenis_kelamin`, `no_hp`, dan `alamat`.

### Dosen

Kolom utama: `nidn`, `nama`, `email`, `program_studi`, `no_hp`, dan `alamat`.

### Prodi

Kolom utama: `kode_prodi`, `nama_prodi`, `jenjang`, `fakultas`, dan `kepala_prodi`.

## Route Utama

- `/mahasiswa` untuk daftar mahasiswa.
- `/pendaftaran-mahasiswa` untuk tambah mahasiswa.
- `/mahasiswa/{mahasiswa}` untuk detail mahasiswa.
- `/dosen` untuk daftar dosen.
- `/dosen/create` untuk tambah dosen.
- `/dosen/{dosen}` untuk detail dosen.
- `/prodi` untuk daftar prodi.
- `/prodi/create` untuk tambah prodi.
- `/prodi/{prodi}` untuk detail prodi.

Route root `/` akan mengarah ke halaman daftar mahasiswa.

## Instalasi

1. Install dependency PHP:

```bash
composer install
```

2. Salin file environment jika belum ada:

```bash
copy .env.example .env
```

3. Generate application key:

```bash
php artisan key:generate
```

4. Atur koneksi database di `.env`, contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=app2_trpl2b
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migrasi dan seeder:

```bash
php artisan migrate:fresh --seed
```

Seeder akan menghapus data akademik lama lalu membuat ulang data prodi, dosen, dan mahasiswa.

## Menjalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Search, Sort, dan Pagination

Setiap halaman daftar mendukung query URL:

- `search`: kata kunci pencarian.
- `sort`: kolom yang diurutkan.
- `direction`: arah urutan, `asc` atau `desc`.

Contoh:

```text
/mahasiswa?search=informatika&sort=nama&direction=asc
/dosen?search=rahma&sort=nidn&direction=desc
/prodi?sort=nama_prodi&direction=asc
```

Pagination memakai 15 data per halaman dan tetap mempertahankan parameter search/sort saat berpindah halaman.

## Testing

Jalankan test otomatis:

```bash
php artisan test
```

Cek route yang tersedia:

```bash
php artisan route:list
```

## Catatan Seeder

Factory yang tersedia:

- `MahasiswaFactory`
- `DosenFactory`
- `ProdiFactory`
- `UserFactory`

Data mahasiswa dan dosen menyimpan `program_studi` sebagai teks sesuai struktur tabel saat ini, bukan foreign key ke tabel `prodis`.
