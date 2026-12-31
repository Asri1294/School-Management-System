@extends('layouts.app')

@section('title', 'Tambah Guru')

@section('content')
    <div class="temp-card form-card">
        <h1 class="page-title">Tambah Guru</h1>
        <p class="form-note"><span class="required-mark">*</span> wajib diisi</p>

        <form action="{{ route('teachers.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <label for="full_name">Nama Lengkap <span class="required-mark">*</span></label>
                <input type="text" id="full_name" name="full_name" class="form-input"
                    value="{{ old('full_name') }}" placeholder="Ketik nama lengkap guru" autofocus autocomplete="off">
                @error('full_name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-two-columns">
                <div class="form-row">
                    <label for="nip">NIP</label>
                    <input type="text" id="nip" name="nip" class="form-input"
                        value="{{ old('nip') }}" placeholder="Kosongkan jika honorer" maxlength="20" autocomplete="off">
                    @error('nip')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <label for="phone">Telepon</label>
                    <input type="text" id="phone" name="phone" class="form-input"
                        value="{{ old('phone') }}" placeholder="Nomor telepon" maxlength="20" autocomplete="off">
                    @error('phone')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <label for="email">Email <span class="required-mark">*</span></label>
                <input type="email" id="email" name="email" class="form-input" autocomplete="off"
                    value="{{ old('email') }}" placeholder="nama@gmail.com">
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label for="password">Kata Sandi <span class="required-mark">*</span></label>
                <input type="password" id="password" name="password" class="form-input" autocomplete="new-password"
                    placeholder="Minimal 8 karakter">
                @error('password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label for="password_confirmation">Ulangi Kata Sandi <span class="required-mark">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                    class="form-input" placeholder="Ketik ulang kata sandi">
            </div>

            <div class="form-row">
                <div class="group-title">Mata Pelajaran</div>
                <div class="checkbox-list">
                    @foreach ($subjects as $subject)
                        <label>
                            <input type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                                {{ in_array($subject->id, old('subjects', [])) ? 'checked' : '' }}>
                            {{ $subject->name }}
                        </label>
                    @endforeach
                </div>
                @error('subjects.*')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Simpan</button>
                <a href="{{ route('teachers.index') }}" class="button-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection