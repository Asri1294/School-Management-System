@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
    <div class="temp-card">
        <h1 class="judul-halaman">Daftar Siswa</h1>
        @php $selectedClass = $classes->firstWhere('id', request('class')); @endphp
        <p class="info-cetak">
            Sistem Manajemen Sekolah<br>
            {{ $selectedClass ? $selectedClass->name . ' (' . $selectedClass->academic_year . ')' : 'Semua kelas' }}
            - Dicetak {{ now('Asia/Makassar')->translatedFormat('j F Y') }}
        </p>
        @if (session('success'))
            <div class="pesan-sukses">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('students.index') }}" class="bar-saring">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS" autofocus>

            <button type="submit" class="tombol-ikon" title="Cari" aria-label="Cari">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="16.5" y1="16.5" x2="21" y2="21"></line>
                </svg>
            </button>

            <a href="{{ route('students.index') }}" class="tombol-ikon tombol-reset" title="Atur ulang" aria-label="Atur ulang">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                </svg>
            </a>

                <select name="class" onchange="this.form.submit()">
                <option value="">Kelas</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()">
                <option value="">Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="transferred" @selected(request('status') === 'transferred')>Pindah</option>
            </select>

            <select name="sort" onchange="this.form.submit()">
                <option value="">Urutkan</option>
                <option value="class_asc" @selected(request('sort') === 'class_asc')>Kelas 1-6</option>
                <option value="class_desc" @selected(request('sort') === 'class_desc')>Kelas 6-1</option>
                <option value="az" @selected(request('sort') === 'az')>Nama A-Z</option>
                <option value="za" @selected(request('sort') === 'za')>Nama Z-A</option>
                <option value="newest" @selected(request('sort') === 'newest')>Terbaru</option>
                <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
            </select>
        </form>
        <div class="bar-alat">
            <span class="total-data">Total: {{ number_format($students->count(), 0, ',', '.') }} siswa</span>

            <div class="aksi-grup">
                <button type="button" class="tombol-batal tombol-cetak" onclick="window.print()">Cetak</button>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('students.create') }}" class="tombol-tambah">+ Tambah Siswa</a>
                @endif
            </div>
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
                            <td>
                                <span class="lencana {{ $student->status === 'active' ? 'lencana-aktif' : 'lencana-pindah' }}">
                                    {{ $student->status === 'active' ? 'Aktif' : 'Pindah' }}
                                </span>
                            </td>
                            @if (auth()->user()->role === 'admin')
                                <td class="kolom-aksi">
                                    <div class="aksi-grup">
                                        <a href="{{ route('students.edit', $student) }}" class="tombol-ubah">Ubah</a>
                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                            data-confirm="Yakin ingin menghapus data siswa {{ $student->full_name }}?">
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