@extends('layouts.app')

@section('title', 'Guru')

@section('content')
    <div class="temp-card">
        <h1 class="judul-halaman">Data Guru</h1>
        @if (session('success'))
            <div class="pesan-sukses">{{ session('success') }}</div>
        @endif

        <div class="bar-alat">
            <span class="total-data">Total: {{ $teachers->count() }} guru</span>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('teachers.create') }}" class="tombol-tambah">+ Tambah Guru</a>
        @endif
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-data">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Mata Pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $teacher->nip ?? '-' }}</td>
                            <td>{{ $teacher->full_name }}</td>
                            <td>{{ $teacher->email ?? '-' }}</td>
                            <td>{{ $teacher->phone ?? '-' }}</td>
                            <td>{{ $teacher->subjects->pluck('code')->implode(', ') ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection