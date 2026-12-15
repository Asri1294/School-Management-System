@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
    <div class="temp-card">
        <h1 class="judul-halaman">Daftar Siswa</h1>
        @if (session('success'))
            <div class="pesan-sukses">{{ session('success') }}</div>
        @endif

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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection