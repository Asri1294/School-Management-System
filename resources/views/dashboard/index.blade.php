@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="temp-card">
        <h1>Dashboard</h1>
        <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
        <p>Peran Anda: <strong>{{ ['admin' => 'Admin', 'teacher' => 'Guru', 'student' => 'Siswa'][auth()->user()->role] }}</strong></p>

        @if ($summary)
            <div class="card-grid">
                <div class="stat-card">
                    <span class="stat-number">{{ number_format($summary['students'], 0, ',', '.') }}</span>
                    <span class="stat-label">Siswa</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">{{ number_format($summary['teachers'], 0, ',', '.') }}</span>
                    <span class="stat-label">Guru</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">{{ number_format($summary['classes'], 0, ',', '.') }}</span>
                    <span class="stat-label">Kelas</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">{{ number_format($summary['subjects'], 0, ',', '.') }}</span>
                    <span class="stat-label">Mata Pelajaran</span>
                </div>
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
        @else
            <p class="note">Data siswa untuk akun ini belum tersedia.</p>
        @endif
    </div>
@endsection