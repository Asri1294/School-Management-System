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

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">Keluar</button>
            </form>
        </div>
    </div>
</body>
</html>