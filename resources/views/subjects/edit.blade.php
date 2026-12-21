@extends('layouts.app')

@section('title', 'Ubah Mata Pelajaran')

@section('content')
    <div class="temp-card kartu-form">
        <h1 class="judul-halaman">Ubah Mata Pelajaran</h1>
        <p class="catatan-form"><span class="form-wajib">*</span> wajib diisi</p>

        <form action="{{ route('subjects.update', $subject) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-baris">
                <label for="code">Kode <span class="form-wajib">*</span></label>
                <input type="text" id="code" name="code" class="form-input"
                    value="{{ old('code', $subject->code) }}" placeholder="Contoh: MTK" maxlength="20" autocomplete="off" autofocus>
                @error('code')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-baris">
                <label for="name">Nama Mata Pelajaran <span class="form-wajib">*</span></label>
                <input type="text" id="name" name="name" class="form-input"
                    value="{{ old('name', $subject->name) }}" placeholder="Contoh: Matematika" autocomplete="off">
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-aksi">
                <button type="submit" class="tombol-utama">Simpan Perubahan</button>
                <a href="{{ route('subjects.index') }}" class="tombol-batal">Batal</a>
            </div>
        </form>
    </div>
@endsection