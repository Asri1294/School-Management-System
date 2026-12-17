<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - School Management System</title>
    <link rel="stylesheet" href="{{ asset('css/main-style.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <h1>School Management System</h1>
        <p class="subtitle">Silakan masuk dengan akun Anda</p>

        <form method="POST" action="{{ route('login.process') }}" novalidate>
            @csrf

            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh: nama@gmail.com" autofocus>
                @error('email')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password <span class="required">*</span></label>
                <input type="password" id="password" name="password" placeholder="Masukkan password">
                @error('password')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <label class="remember">
                <input type="checkbox" name="remember"> Ingat saya
            </label>

            <button type="submit" class="btn btn-block">Masuk</button>
        </form>
    </div>
    <script src="{{ asset('js/sandi.js') }}"></script>
</body>
</html>