@extends('layouts.app')

@section('title', 'Ubah Guru')

@section('content')
    @php
        $terpilih = $errors->any() ? old('subjects', []) : $teacher->subjects->pluck('id')->all();
    @endphp

    <div class="temp-card kartu-form">
        <h1 class="judul-halaman">Ubah Guru</h1>
        <p class="catatan-form"><span class="form-wajib">*</span> wajib diisi</p>

        <form action="{{ route('teachers.update', $teacher) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-baris">
                <label for="full_name">Nama Lengkap <span class="form-wajib">*</span></label>
                <input type="text" id="full_name" name="full_name" class="form-input"
                    value="{{ old('full_name', $teacher->full_name) }}" placeholder="Ketik nama lengkap guru" autocomplete="off" autofocus>
                @error('full_name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-dua-kolom">
                <div class="form-baris">
                    <label for="nip">NIP</label>
                    <input type="text" id="nip" name="nip" class="form-input"
                        value="{{ old('nip', $teacher->nip) }}" placeholder="Kosongkan jika honorer" maxlength="20" autocomplete="off">
                    @error('nip')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-baris">
                    <label for="phone">Telepon</label>
                    <input type="text" id="phone" name="phone" class="form-input"
                        value="{{ old('phone', $teacher->phone) }}" placeholder="Nomor telepon" maxlength="20" autocomplete="off">
                    @error('phone')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            @if ($teacher->user)
                <div class="form-baris">
                    <label for="email">Email <span class="form-wajib">*</span></label>
                    <input type="email" id="email" name="email" class="form-input"
                        value="{{ old('email', $teacher->user->email) }}" placeholder="nama@gmail.com" autocomplete="off">
                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            @endif

            <div class="form-baris">
                <div class="judul-kelompok">Mata Pelajaran</div>
                <div class="daftar-centang">
                    @foreach ($subjects as $subject)
                        <label>
                            <input type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                                {{ in_array($subject->id, $terpilih) ? 'checked' : '' }}>
                            {{ $subject->name }}
                        </label>
                    @endforeach
                </div>
                @error('subjects.*')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-aksi">
                <button type="submit" class="tombol-utama">Simpan Perubahan</button>
                <a href="{{ route('teachers.index') }}" class="tombol-batal">Batal</a>
            </div>
        </form>
    </div>
@endsection