@extends('layouts.app')

@section('title', 'Daftar Mata Pelajaran')

@section('content')
    <div class="temp-card">
        <h1 class="judul-halaman">Daftar Mata Pelajaran</h1>
        @if (session('success'))
            <div class="pesan-sukses">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="pesan-galat">{{ session('error') }}</div>
        @endif

        <div class="bar-alat">
            <span class="total-data">Total: {{ number_format($subjects->count(), 0, ',', '.') }} mata pelajaran</span>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('subjects.create') }}" class="tombol-tambah">+ Tambah Mata Pelajaran</a>
            @endif
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-data">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="kolom-aksi">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subjects as $subject)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $subject->code }}</td>
                            <td>{{ $subject->name }}</td>
                            <td>
                                <div class="daftar-label">
                                    @forelse ($subject->teachers as $teacher)
                                        <span class="lencana lencana-info">{{ $teacher->full_name }}</span>
                                    @empty
                                        <span class="note">Belum ada guru</span>
                                    @endforelse
                                </div>
                            </td>
                            @if (auth()->user()->role === 'admin')
                                <td class="kolom-aksi">
                                    <div class="aksi-grup">
                                        <a href="{{ route('subjects.edit', $subject) }}" class="tombol-ubah">Ubah</a>
                                        <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST"
                                            data-konfirmasi="Yakin ingin menghapus mata pelajaran ini?">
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}">Belum ada data mata pelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection