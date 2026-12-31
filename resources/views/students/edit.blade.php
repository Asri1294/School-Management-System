@extends('layouts.app')

@section('title', 'Ubah Siswa')

@section('content')
    <div class="temp-card form-card">
        <h1 class="page-title">Ubah Siswa</h1>
        <p class="form-note"><span class="required-mark">*</span> wajib diisi</p>

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-two-columns">
            <div class="form-row">
                <label for="nis">NIS <span class="required-mark">*</span></label>
                <input type="text" id="nis" name="nis" class="form-input"
                    value="{{ old('nis', $student->nis) }}" placeholder="Contoh: 2601" maxlength="4" autofocus>
                @error('nis')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label for="class_id">Kelas <span class="required-mark">*</span></label>
                <select id="class_id" name="class_id" class="form-input">
                    <option value="">-- Pilih kelas --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
                            {{ $class->name }} ({{ $class->academic_year }})
                        </option>
                    @endforeach
                </select>
                @error('class_id')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            </div>

            <div class="form-row">
                <label for="full_name">Nama Lengkap <span class="required-mark">*</span></label>
                <input type="text" id="full_name" name="full_name" class="form-input"
                    value="{{ old('full_name', $student->full_name) }}" placeholder="Ketik nama lengkap siswa">
                @error('full_name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label for="date_of_birth">Tanggal Lahir</label>
                <input type="text" id="date_of_birth" name="date_of_birth" class="form-input date-picker"
                    value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" placeholder="Pilih tanggal lahir">
                @error('date_of_birth')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <label for="status">Status <span class="required-mark">*</span></label>
                <select id="status" name="status" class="form-input">
                    <option value="active" {{ old('status', $student->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="transferred" {{ old('status', $student->status) === 'transferred' ? 'selected' : '' }}>Pindah</option>
                </select>
                @error('status')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Simpan Perubahan</button>
                <a href="{{ route('students.index') }}" class="button-cancel">Batal</a>
            </div>
        </form>
    </div>
    
    <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">
    <script src="{{ asset('js/flatpickr.min.js') }}"></script>
    <script src="{{ asset('js/flatpickr-id.js') }}"></script>
    <script>
        flatpickr('.date-picker', {
            locale: 'id',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'j F Y',
            altInputClass: 'form-input',
            maxDate: new Date(Date.now() - 86400000),
            disableMobile: true,
            allowInput: false,
            onReady: function (selectedDates, dateStr, instance) {
                instance.altInput.id = 'date_of_birth_tampil';
                document.querySelector('label[for="date_of_birth"]').setAttribute('for', 'date_of_birth_tampil');
                instance.calendarContainer.querySelectorAll('input, select').forEach(function (isian, urutan) {
                    isian.name = 'kalender_' + urutan;
                });
            }
        });
    </script>
@endsection