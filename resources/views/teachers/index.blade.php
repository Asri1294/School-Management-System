@extends('layouts.app')

@section('title', 'Daftar Guru')

@section('content')
    <div class="temp-card">
        <h1 class="judul-halaman">Daftar Guru</h1>
        <p class="info-cetak">
            Sistem Manajemen Sekolah<br>
            Dicetak {{ now('Asia/Makassar')->translatedFormat('j F Y') }}
        </p>
        @if (session('success'))
            <div class="pesan-sukses">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('teachers.index') }}" class="bar-saring">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIP" autofocus>
            @include('partials.search-button', ['url' => route('teachers.index')])
            <select name="sort" onchange="this.form.submit()">
                <option value="">Urutkan</option>
                <option value="za" @selected(request('sort') === 'za')>Nama Z-A</option>
            </select>
        </form>
        <div class="bar-alat">
            <span class="total-data">Total: {{ number_format($teachers->count(), 0, ',', '.') }} guru</span>
            <div class="aksi-grup">
                <button type="button" class="tombol-batal tombol-cetak" onclick="window.print()">Cetak</button>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('teachers.create') }}" class="tombol-tambah">+ Tambah Guru</a>
                @endif
            </div>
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
                        @if (auth()->user()->role === 'admin')
                            <th class="kolom-aksi">Aksi</th>
                        @endif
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
                            <td>
                                <div class="daftar-label">
                                    @forelse ($teacher->subjects as $subject)
                                        <span class="lencana lencana-info" title="{{ $subject->name }}">{{ $subject->code }}</span>
                                    @empty
                                        -
                                    @endforelse
                                </div>
                            </td>
                            @if (auth()->user()->role === 'admin')
                                <td class="kolom-aksi">
                                    <div class="aksi-grup">
                                        <a href="{{ route('teachers.edit', $teacher) }}" class="tombol-ubah">Ubah</a>
                                        <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST"
                                            data-confirm="Yakin ingin menghapus data guru ini?">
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}">Data guru tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection