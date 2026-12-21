@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
    <div class="temp-card kartu-form">
        <h1 class="judul-halaman">Tambah Kelas</h1>
        <p class="catatan-form"><span class="form-wajib">*</span> wajib diisi</p>

        <form action="{{ route('classes.store') }}" method="POST">
            @csrf

            <div class="form-baris">
                <label for="name">Nama Kelas <span class="form-wajib">*</span></label>
                <input type="text" id="name" name="name" class="form-input"
                    value="{{ old('name') }}" placeholder="Contoh: Kelas 1" maxlength="50" autofocus autocomplete="off">
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-baris">
                <label for="academic_year">Tahun Ajaran <span class="form-wajib">*</span></label>
                <input type="text" id="academic_year" name="academic_year" class="form-input"
                    value="{{ old('academic_year') }}" placeholder="Contoh: 2026/2027" maxlength="9">
                @error('academic_year')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-aksi">
                <button type="submit" class="tombol-utama">Simpan</button>
                <a href="{{ route('classes.index') }}" class="tombol-batal">Batal</a>
            </div>
        </form>
    </div>
@endsection