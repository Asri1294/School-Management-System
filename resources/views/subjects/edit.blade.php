@extends('layouts.app')

@section('title', 'Ubah Mata Pelajaran')

@section('content')
    <div class="temp-card form-card">
        <h1 class="page-title">Ubah Mata Pelajaran</h1>
        <p class="form-note"><span class="required-mark">*</span> wajib diisi</p>

        <form action="{{ route('subjects.update', $subject) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <label for="code">Kode <span class="required-mark">*</span></label>
                <input type="text" id="code" name="code" class="form-input"
                    value="{{ old('code', $subject->code) }}" placeholder="Contoh: MTK" maxlength="20" autocomplete="off" autofocus>
                @error('code')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label for="name">Nama Mata Pelajaran <span class="required-mark">*</span></label>
                <input type="text" id="name" name="name" class="form-input"
                    value="{{ old('name', $subject->name) }}" placeholder="Contoh: Matematika" autocomplete="off">
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Simpan Perubahan</button>
                <a href="{{ route('subjects.index') }}" class="button-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection