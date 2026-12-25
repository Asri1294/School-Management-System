@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
    <div class="temp-card kartu-form">
        <h1 class="judul-halaman">Tambah Jadwal</h1>
        <p class="catatan-form"><span class="form-wajib">*</span> wajib diisi</p>

        <form action="{{ route('schedules.store') }}" method="POST">
            @csrf
            @include('schedules.form')

            <div class="form-aksi">
                <button type="submit" class="tombol-utama">Simpan</button>
                <a href="{{ route('schedules.index', ['kelas' => $schedule->class_id, 'semester' => $schedule->semester]) }}" class="tombol-batal">Batal</a>
            </div>
        </form>
    </div>
@endsection