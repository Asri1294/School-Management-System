@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
    <div class="temp-card form-card">
        <h1 class="page-title">Tambah Jadwal</h1>
        <p class="form-note"><span class="required-mark">*</span> wajib diisi</p>

        <form action="{{ route('schedules.store') }}" method="POST">
            @csrf
            @include('schedules.form')

            <div class="form-actions">
                <button type="submit" class="button-primary">Simpan</button>
                <a href="{{ route('schedules.index', ['class' => $schedule->class_id, 'semester' => $schedule->semester]) }}" class="button-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection