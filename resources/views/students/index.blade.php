@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
    <div class="temp-card">
        <h1 class="judul-halaman">Daftar Siswa</h1>
        @if (session('success'))
            <div class="pesan-sukses">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('students.index') }}" class="bar-saring">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau NIS" autofocus>

            <select name="kelas">
                <option value="">Semua kelas</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('kelas') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>

            <select name="status">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="transferred" @selected(request('status') === 'transferred')>Pindah</option>
            </select>

            <select name="urut">
                <option value="">Kelas 1-6</option>
                <option value="kelas_turun" @selected(request('urut') === 'kelas_turun')>Kelas 6-1</option>
                <option value="az" @selected(request('urut') === 'az')>Nama A-Z</option>
                <option value="za" @selected(request('urut') === 'za')>Nama Z-A</option>
                <option value="terbaru" @selected(request('urut') === 'terbaru')>Terbaru</option>
                <option value="terlama" @selected(request('urut') === 'terlama')>Terlama</option>
            </select>

            <button type="submit" class="tombol-cari">Terapkan</button>
            <a href="{{ route('students.index') }}">Atur ulang</a>
        </form>
        <div class="bar-alat">
            <span class="total-data">Total: {{ $students->count() }} siswa</span>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('students.create') }}" class="tombol-tambah">+ Tambah Siswa</a>
            @endif
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-data">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>Tanggal Lahir</th>
                        <th>Status</th>
                    @if (auth()->user()->role === 'admin')
                        <th class="kolom-aksi">Aksi</th>
                    @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $student->nis }}</td>
                            <td>{{ $student->full_name }}</td>
                            <td>{{ $student->class_name }}</td>
                            <td>{{ $student->date_of_birth?->translatedFormat('j M Y') }}</td>
                            <td>{{ $student->status === 'active' ? 'Aktif' : 'Pindah' }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td class="kolom-aksi">
                                    <div class="aksi-grup">
                                        <a href="{{ route('students.edit', $student->id) }}" class="tombol-ubah">Ubah</a>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}">Data siswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection