@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="temp-card">
        <h1>Dashboard</h1>
        <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
        <p>Peran Anda: <strong>{{ ['admin' => 'Admin', 'teacher' => 'Guru', 'student' => 'Siswa'][auth()->user()->role] }}</strong></p>

        @if ($summary)
            <div class="card-grid">
                @foreach ([
                    ['students', 'Siswa', '👦'],
                    ['teachers', 'Guru', '🎓'],
                    ['classes', 'Kelas', '🏫'],
                    ['subjects', 'Mata Pelajaran', '📚'],
                ] as [$kunci, $label, $ikon])
                    <a href="{{ route($kunci . '.index') }}" class="stat-card">
                        <span class="stat-ikon">{{ $ikon }}</span>
                        <span class="stat-number">{{ number_format($summary[$kunci], 0, ',', '.') }}</span>
                        <span class="stat-label">{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        @elseif ($student)
            <h2>Data Diri</h2>
            <table class="data-diri">
                <tr><th>NIS</th><td>{{ $student->nis }}</td></tr>
                <tr><th>Nama Lengkap</th><td>{{ $student->full_name }}</td></tr>
                <tr><th>Kelas</th><td>{{ $student->class_name }}</td></tr>
                <tr><th>Tahun Ajaran</th><td>{{ $student->academic_year }}</td></tr>
                <tr><th>Tanggal Lahir</th><td>{{ $student->date_of_birth?->translatedFormat('j M Y') ?? '-' }}</td></tr>
                <tr><th>Status</th><td>{{ $student->status === 'active' ? 'Aktif' : 'Pindah' }}</td></tr>
            </table>
            
            <h2>Daftar Mata Pelajaran Sekolah</h2>
            <table class="tabel-pengampu">
                <tr><th>Kode</th><th>Mata Pelajaran</th></tr>
                @forelse ($mapelSekolah as $mapel)
                    <tr>
                        <td>{{ $mapel->code }}</td>
                        <td>{{ $mapel->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">Belum ada data mata pelajaran.</td></tr>
                @endforelse
            </table>
        @else
            <p class="note">Data siswa untuk akun ini belum tersedia.</p>
        @endif
    </div>

    @if ($summary)
        <div class="dashboard-bawah dua-kolom">
            <div class="temp-card">
                <h2>Jumlah Siswa per Kelas</h2>
                @php $terbanyak = max($perKelas->max('total') ?? 0, 1); @endphp
                <div class="grafik">
                    @forelse ($perKelas as $kelas)
                        <div class="grafik-kolom">
                            <div class="grafik-jalur">
                                <strong>{{ $kelas->total }}</strong>
                                <div class="grafik-isi" style="height: {{ round($kelas->total / $terbanyak * 150) }}px"></div>
                            </div>
                            <span>{{ $kelas->name }}</span>
                        </div>
                    @empty
                        <p class="note">Belum ada data kelas.</p>
                    @endforelse
                </div>
            </div>
            <div class="temp-card">
                <h2>Guru Pengampu per Mapel</h2>
                <table class="tabel-pengampu">
                    <tr><th>Mata Pelajaran</th><th class="angka">Jumlah Guru</th></tr>
                    @forelse ($pengampu as $mapel)
                        <tr>
                            <td>{{ $mapel->name }}</td>
                            <td class="angka">{{ number_format($mapel->teachers_count, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2">Belum ada data mata pelajaran.</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
    @endif
@endsection