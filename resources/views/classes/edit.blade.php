@extends('layouts.app')

@section('title', 'Ubah Kelas')

@section('content')
    <div class="temp-card form-card">
        <h1 class="page-title">Ubah Kelas</h1>
        <p class="form-note"><span class="required-mark">*</span> wajib diisi</p>

        <form action="{{ route('classes.update', $schoolClass) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <label for="name">Nama Kelas <span class="required-mark">*</span></label>
                <input type="text" id="name" name="name" class="form-input"
                    value="{{ old('name', $schoolClass->name) }}" placeholder="Contoh: Kelas 1" maxlength="50" autocomplete="off" autofocus>
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label for="academic_year">Tahun Ajaran <span class="required-mark">*</span></label>
                <input type="text" id="academic_year" name="academic_year" class="form-input"
                    value="{{ old('academic_year', $schoolClass->academic_year) }}" placeholder="Contoh: 2026/2027" maxlength="9" autocomplete="off">
                @error('academic_year')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Simpan Perubahan</button>
                <a href="{{ route('classes.index') }}" class="button-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection