@extends('layouts.app')

@section('title', 'Ubah Jadwal')

@section('content')
    <div class="temp-card kartu-form">
        <h1 class="judul-halaman">Ubah Jadwal</h1>
        <p class="catatan-form"><span class="form-wajib">*</span> wajib diisi</p>

        <form action="{{ route('schedules.update', $schedule) }}" method="POST">
            @csrf
            @method('PUT')
            @include('schedules.form')

            <div class="form-aksi">
                <button type="submit" class="tombol-utama">Simpan Perubahan</button>
                <a href="{{ route('schedules.index', ['kelas' => $schedule->class_id, 'semester' => $schedule->semester]) }}" class="tombol-batal">Batal</a>
            </div>
        </form>
    </div>
@endsection