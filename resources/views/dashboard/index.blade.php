@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
        $roleLabel = ['admin' => 'Admin', 'teacher' => 'Guru', 'student' => 'Siswa'][$user->role] ?? $user->role;
        $initial = strtoupper(substr($user->name, 0, 1));
    @endphp

    <div class="temp-card dash-top-card">
        <div class="dash-hero">
            <div class="dash-avatar" aria-hidden="true">{{ $initial }}</div>
            <div class="dash-greeting">
                <p class="dash-small">Dashboard</p>
                <h1>Selamat datang, <strong>{{ $user->name }}</strong></h1>
                <div class="dash-badge-row">
                    <span class="badge badge-info">Peran: {{ $roleLabel }}</span>
                    @if ($student)
                        <span class="badge badge-info">{{ $student->class_name }}</span>
                        <span class="badge badge-info">NIS {{ $student->nis }}</span>
                        <span class="badge {{ $student->status === 'active' ? 'badge-active' : 'badge-transferred' }}">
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
                        <span class="stat-icon" aria-hidden="true">{{ $icon }}</span>
                        <span class="stat-number">{{ number_format($summary[$key], 0, ',', '.') }}</span>
                        <span class="stat-label">{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        @elseif ($student)
            <div class="dash-section">
                <h2>Data Diri</h2>
                <div class="profile-grid">
                    <div class="profile-item">
                        <span class="profile-label">NIS</span>
                        <span class="profile-value">{{ $student->nis }}</span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">Nama Lengkap</span>
                        <span class="profile-value">{{ $student->full_name }}</span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">Kelas</span>
                        <span class="profile-value">{{ $student->class_name }}</span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">Tahun Ajaran</span>
                        <span class="profile-value">{{ $student->academic_year }}</span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">Tanggal Lahir</span>
                        <span class="profile-value">{{ $student->date_of_birth?->translatedFormat('j M Y') ?? '-' }}</span>
                    </div>
                    <div class="profile-item">
                        <span class="profile-label">Status</span>
                        <span class="profile-value">
                            <span class="badge {{ $student->status === 'active' ? 'badge-active' : 'badge-transferred' }}">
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
        <div class="dashboard-bottom two-columns">
            <div class="temp-card">
                <h2>Jumlah Siswa per Kelas</h2>
                @php $highest = max($studentsPerClass->max('total') ?? 0, 1); @endphp
                <div class="chart">
                    @forelse ($studentsPerClass as $schoolClass)
                        <div class="chart-column" title="{{ $schoolClass->name }}: {{ $schoolClass->total }} siswa">
                            <div class="chart-track">
                                <strong>{{ number_format($schoolClass->total, 0, ',', '.') }}</strong>
                                <div class="chart-fill" style="height: {{ round($schoolClass->total / $highest * 150) }}px"></div>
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
                <div class="teacher-table-wrapper">
                    <table class="teacher-table">
                        <tr><th>Mata Pelajaran</th><th class="number">Jumlah Guru</th></tr>
                        @forelse ($teachersPerSubject as $subject)
                            <tr>
                                <td>{{ $subject->name }}</td>
                                <td class="number"><span class="teacher-count">{{ number_format($subject->teachers_count, 0, ',', '.') }}</span></td>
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