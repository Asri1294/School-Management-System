@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="temp-card">
        <h1>Dashboard</h1>
        <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
        <p>Peran Anda: <strong>{{ auth()->user()->role }}</strong></p>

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
        @else
            <p class="note">Informasi pribadi dan kelas Anda akan ditampilkan di halaman ini.</p>
        @endif
    </div>
@endsection