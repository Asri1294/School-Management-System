@extends('layouts.app')

@section('title', 'Daftar Kelas')

@section('content')
    <div class="temp-card kartu-sedang">
        <h1 class="judul-halaman">Daftar Kelas</h1>
        <p class="info-cetak">
            Sistem Manajemen Sekolah<br>
            {{ request('tahun') ? 'Tahun ajaran ' . request('tahun') : 'Semua tahun ajaran' }}
            - Dicetak {{ now('Asia/Makassar')->translatedFormat('j F Y') }}
        </p>
        @if (session('success'))
            <div class="pesan-sukses">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="pesan-galat">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('classes.index') }}" class="bar-saring">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama kelas" autofocus>
            @include('partials.tombol-cari', ['alamat' => route('classes.index')])
            <select name="tahun" onchange="this.form.submit()">
                <option value="">Tahun ajaran</option>
                @foreach ($daftarTahun as $tahun)
                    <option value="{{ $tahun }}" @selected(request('tahun') === $tahun)>{{ $tahun }}</option>
                @endforeach
            </select>
        </form>
        <div class="bar-alat">
            <span class="total-data">Total: {{ number_format($classes->count(), 0, ',', '.') }} kelas</span>
            <div class="aksi-grup">
                <button type="button" class="tombol-batal tombol-cetak" onclick="window.print()">Cetak</button>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('classes.create') }}" class="tombol-tambah">+ Tambah Kelas</a>
                @endif
            </div>
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-data">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Tahun Ajaran</th>
                        <th class="angka">Jumlah Siswa</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="kolom-aksi">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classes as $class)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $class->name }}</td>
                            <td>{{ $class->academic_year }}</td>
                            <td class="angka">{{ number_format($class->student_count, 0, ',', '.') }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td class="kolom-aksi">
                                    <div class="aksi-grup">
                                        <a href="{{ route('classes.edit', $class) }}" class="tombol-ubah">Ubah</a>
                                        <form action="{{ route('classes.destroy', $class->id) }}" method="POST"
                                            data-konfirmasi="Yakin ingin menghapus kelas ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tombol-hapus">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}">Data kelas tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection