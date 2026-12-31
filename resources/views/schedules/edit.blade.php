@extends('layouts.app')

@section('title', 'Ubah Jadwal')

@section('content')
    <div class="temp-card form-card">
        <h1 class="page-title">Ubah Jadwal</h1>
        <p class="form-note"><span class="required-mark">*</span> wajib diisi</p>

        <form action="{{ route('schedules.update', $schedule) }}" method="POST">
            @csrf
            @method('PUT')
            @include('schedules.form')

            <div class="form-actions">
                <button type="submit" class="button-primary">Simpan Perubahan</button>
                <a href="{{ route('schedules.index', ['class' => $schedule->class_id, 'semester' => $schedule->semester]) }}" class="button-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection