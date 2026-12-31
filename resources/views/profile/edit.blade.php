@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="temp-card kartu-form">
        <h1 class="judul-halaman">Profil Saya</h1>

        @if (session('success'))
            <div class="pesan-sukses">{{ session('success') }}</div>
        @endif

        <p class="catatan-form"><span class="form-wajib">*</span> wajib diisi</p>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-baris">
                <label for="photo">Foto Profil</label>
                @if ($user->photo)
                    <img src="{{ asset('uploads/profiles/' . $user->photo) }}" alt="Foto profil" class="foto-besar">
                @endif
                <input type="file" id="photo" name="photo" class="form-input" accept=".jpg,.jpeg,.png">
                @error('photo') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-baris">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-input" value="{{ $user->email }}" autocomplete="email" disabled>
            </div>

            <div class="form-baris">
                <label for="name">Nama <span class="form-wajib">*</span></label>
                <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $user->name) }}" placeholder="Nama lengkap" autofocus autocomplete="name">
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <p class="catatan-form">Kosongkan tiga isian di bawah bila tidak ingin mengganti kata sandi.</p>

            <div class="form-baris">
                <label for="current_password">Kata Sandi Lama</label>
                <input type="password" id="current_password" name="current_password" class="form-input" placeholder="Kata sandi sekarang" autocomplete="current-password">
                @error('current_password') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-baris">
                <label for="password">Kata Sandi Baru</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="Minimal 8 karakter" autocomplete="new-password">
                @error('password') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-baris">
                <label for="password_confirmation">Ulangi Kata Sandi Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Ketik ulang" autocomplete="new-password">
            </div>

            <div class="form-aksi">
                <button type="submit" class="tombol-utama">Simpan</button>
            </div>
        </form>
    </div>
@endsection