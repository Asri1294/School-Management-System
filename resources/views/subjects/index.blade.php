@extends('layouts.app')

@section('title', 'Daftar Mata Pelajaran')

@section('content')
    <div class="temp-card">
        <h1 class="judul-halaman">Daftar Mata Pelajaran</h1>
        <p class="info-cetak">
            Sistem Manajemen Sekolah<br>
            Dicetak {{ now('Asia/Makassar')->translatedFormat('j F Y') }}
        </p>
        @if (session('success'))
            <div class="pesan-sukses">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="pesan-galat">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('subjects.index') }}" class="bar-saring">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode atau nama" autofocus>
            @include('partials.tombol-cari', ['alamat' => route('subjects.index')])
            <select name="urut" onchange="this.form.submit()">
                <option value="">Nama A-Z</option>
                <option value="za" @selected(request('urut') === 'za')>Nama Z-A</option>
                <option value="kode" @selected(request('urut') === 'kode')>Urut kode</option>
            </select>
        </form>
        <div class="bar-alat">
            <span class="total-data">Total: {{ number_format($subjects->count(), 0, ',', '.') }} mata pelajaran</span>
            <div class="aksi-grup">
                <button type="button" class="tombol-batal tombol-cetak" onclick="window.print()">Cetak</button>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('subjects.create') }}" class="tombol-tambah">+ Tambah Mata Pelajaran</a>
                @endif
            </div>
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}">Data mata pelajaran tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection