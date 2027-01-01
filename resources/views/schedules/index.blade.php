@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')

@section('content')
    <div class="temp-card">
        <h1 class="page-title">Jadwal Pelajaran</h1>
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('schedules.index') }}" class="filter-bar">
            <select name="class" aria-label="Kelas" onchange="this.form.submit()" autofocus>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected($classId === $class->id)>
                        {{ $class->name }} ({{ $class->academic_year }})
                    </option>
                @endforeach
            </select>
            <select name="semester" aria-label="Semester" onchange="this.form.submit()">
                <option value="1" @selected($semester === 1)>Semester 1</option>
                <option value="2" @selected($semester === 2)>Semester 2</option>
            </select>
        </form>

        <div class="toolbar">
            <span class="total-count">Total: {{ number_format($schedules->count(), 0, ',', '.') }} jadwal</span>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('schedules.create', ['class' => $classId, 'semester' => $semester]) }}" class="button-add">+ Tambah Jadwal</a>
            @endif
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mata Pelajaran / Kegiatan</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="action-column">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $dayNames[$schedule->day] }}</td>
                            <td>
                                {{ str_replace(':', '.', substr($schedule->start_time, 0, 5)) }} -
                                {{ str_replace(':', '.', substr($schedule->end_time, 0, 5)) }}
                            </td>
                            <td>{{ $schedule->subject?->name ?? $schedule->activity }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td class="action-column">
                                    <div class="action-group">
                                        <a href="{{ route('schedules.edit', $schedule) }}" class="button-edit" title="Ubah" aria-label="Ubah">@include('partials.icon-edit')</a>
                                        <form action="{{ route('schedules.destroy', $schedule) }}" method="POST"
                                            data-confirm="Yakin ingin menghapus jadwal ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button-delete" title="Hapus" aria-label="Hapus">@include('partials.icon-delete')</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}">Belum ada jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection