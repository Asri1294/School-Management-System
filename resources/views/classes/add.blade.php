@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
    <div class="temp-card form-card">
        <h1 class="page-title">Tambah Kelas</h1>
        <p class="form-note"><span class="required-mark">*</span> wajib diisi</p>

        <form action="{{ route('classes.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <label for="name">Nama Kelas <span class="required-mark">*</span></label>
                <input type="text" id="name" name="name" class="form-input"
                    value="{{ old('name') }}" placeholder="Contoh: Kelas 1" maxlength="50" autofocus autocomplete="off">
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label for="academic_year">Tahun Ajaran <span class="required-mark">*</span></label>
                <input type="text" id="academic_year" name="academic_year" class="form-input"
                    value="{{ old('academic_year') }}" placeholder="Contoh: 2026/2027" maxlength="9">
                @error('academic_year')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Simpan</button>
                <a href="{{ route('classes.index') }}" class="button-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection