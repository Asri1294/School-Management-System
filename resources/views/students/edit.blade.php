@extends('layouts.app')

@section('title', 'Ubah Siswa')

@section('content')
    <div class="temp-card kartu-form">
        <h1 class="judul-halaman">Ubah Siswa</h1>
        <p class="catatan-form"><span class="form-wajib">*</span> wajib diisi</p>

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-dua-kolom">
            <div class="form-baris">
                <label for="nis">NIS <span class="form-wajib">*</span></label>
                <input type="text" id="nis" name="nis" class="form-input"
                    value="{{ old('nis', $student->nis) }}" placeholder="Contoh: 2601" maxlength="4" autofocus>
                @error('nis')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-baris">
                <label for="class_id">Kelas <span class="form-wajib">*</span></label>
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

            <div class="form-baris">
                <label for="full_name">Nama Lengkap <span class="form-wajib">*</span></label>
                <input type="text" id="full_name" name="full_name" class="form-input"
                    value="{{ old('full_name', $student->full_name) }}" placeholder="Ketik nama lengkap siswa">
                @error('full_name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-baris">
                <label for="date_of_birth">Tanggal Lahir</label>
                <input type="text" id="date_of_birth" name="date_of_birth" class="form-input pilih-tanggal"
                    value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" placeholder="Pilih tanggal lahir">
                @error('date_of_birth')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-baris">
                <label for="status">Status <span class="form-wajib">*</span></label>
                <select id="status" name="status" class="form-input">
                    <option value="active" {{ old('status', $student->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="transferred" {{ old('status', $student->status) === 'transferred' ? 'selected' : '' }}>Pindah</option>
                </select>
                @error('status')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-aksi">
                <button type="submit" class="tombol-utama">Simpan Perubahan</button>
                <a href="{{ route('students.index') }}" class="tombol-batal">Batal</a>
            </div>
        </form>
    </div>
    
    <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">
    <script src="{{ asset('js/flatpickr.min.js') }}"></script>
    <script src="{{ asset('js/flatpickr-id.js') }}"></script>
    <script>
        flatpickr('.pilih-tanggal', {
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