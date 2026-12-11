<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - School Management System</title>
    <link rel="stylesheet" href="{{ asset('css/main-style.css') }}">
</head>
<body>
    <div class="temp-page">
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

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">Keluar</button>
            </form>
        </div>
    </div>
</body>
</html>