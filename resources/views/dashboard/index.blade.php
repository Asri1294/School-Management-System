@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
        $roleLabel = ['admin' => 'Admin', 'teacher' => 'Guru', 'student' => 'Siswa'][$user->role] ?? $user->role;
        $initial = strtoupper(substr($user->name, 0, 1));
    @endphp

    <div class="temp-card dash-kartu-atas">
        <div class="dash-hero">
            <div class="dash-avatar" aria-hidden="true">{{ $initial }}</div>
            <div class="dash-sambutan">
                <p class="dash-kecil">Dashboard</p>
                <h1>Selamat datang, <strong>{{ $user->name }}</strong></h1>
                <div class="dash-lencana-baris">
                    <span class="lencana lencana-info">Peran: {{ $roleLabel }}</span>
                    @if ($student)
                        <span class="lencana lencana-info">{{ $student->class_name }}</span>
                        <span class="lencana lencana-info">NIS {{ $student->nis }}</span>
                        <span class="lencana {{ $student->status === 'active' ? 'lencana-aktif' : 'lencana-pindah' }}">
                            {{ $student->status === 'active' ? 'Aktif' : 'Pindah' }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        @if ($summary)
            <div class="card-grid">
                @foreach ([
                    ['students', 'Siswa', '👦'],
                    ['teachers', 'Guru', '🎓'],
                    ['classes', 'Kelas', '🏫'],
                    ['subjects', 'Mata Pelajaran', '📚'],
                ] as [$key, $label, $icon])
                    <a href="{{ route($key . '.index') }}" class="stat-card">
                        <span class="stat-ikon" aria-hidden="true">{{ $icon }}</span>
                        <span class="stat-number">{{ number_format($summary[$key], 0, ',', '.') }}</span>
                        <span class="stat-label">{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        @elseif ($student)
            <div class="dash-bagian">
                <h2>Data Diri</h2>
                <div class="profil-grid">
                    <div class="profil-item">
                        <span class="profil-label">NIS</span>
                        <span class="profil-nilai">{{ $student->nis }}</span>
                    </div>
                    <div class="profil-item">
                        <span class="profil-label">Nama Lengkap</span>
                        <span class="profil-nilai">{{ $student->full_name }}</span>
                    </div>
                    <div class="profil-item">
                        <span class="profil-label">Kelas</span>
                        <span class="profil-nilai">{{ $student->class_name }}</span>
                    </div>
                    <div class="profil-item">
                        <span class="profil-label">Tahun Ajaran</span>
                        <span class="profil-nilai">{{ $student->academic_year }}</span>
                    </div>
                    <div class="profil-item">
                        <span class="profil-label">Tanggal Lahir</span>
                        <span class="profil-nilai">{{ $student->date_of_birth?->translatedFormat('j M Y') ?? '-' }}</span>
                    </div>
                    <div class="profil-item">
                        <span class="profil-label">Status</span>
                        <span class="profil-nilai">
                            <span class="lencana {{ $student->status === 'active' ? 'lencana-aktif' : 'lencana-pindah' }}">
                                {{ $student->status === 'active' ? 'Aktif' : 'Pindah' }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        @else
            <p class="note">Data siswa untuk akun ini belum tersedia.</p>
        @endif
    </div>

    @if ($student)
        @include('partials.schedule-grid')
    @endif

    @if ($summary)
        <div class="dashboard-bawah dua-kolom">
            <div class="temp-card">
                <h2>Jumlah Siswa per Kelas</h2>
                @php $highest = max($studentsPerClass->max('total') ?? 0, 1); @endphp
                <div class="grafik">
                    @forelse ($studentsPerClass as $schoolClass)
                        <div class="grafik-kolom" title="{{ $schoolClass->name }}: {{ $schoolClass->total }} siswa">
                            <div class="grafik-jalur">
                                <strong>{{ number_format($schoolClass->total, 0, ',', '.') }}</strong>
                                <div class="grafik-isi" style="height: {{ round($schoolClass->total / $highest * 150) }}px"></div>
                            </div>
                            <span>{{ $schoolClass->name }}</span>
                        </div>
                    @empty
                        <p class="note">Belum ada data kelas.</p>
                    @endforelse
                </div>
            </div>
            <div class="temp-card">
                <h2>Guru Pengampu per Mapel</h2>
                <div class="tabel-pengampu-bungkus">
                    <table class="tabel-pengampu">
                        <tr><th>Mata Pelajaran</th><th class="angka">Jumlah Guru</th></tr>
                        @forelse ($teachersPerSubject as $subject)
                            <tr>
                                <td>{{ $subject->name }}</td>
                                <td class="angka"><span class="pengampu-angka">{{ number_format($subject->teachers_count, 0, ',', '.') }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="2">Belum ada data mata pelajaran.</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection