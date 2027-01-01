@extends('layouts.app')

@section('title', 'Daftar Kelas')

@section('content')
    <div class="temp-card card-medium">
        <h1 class="page-title">Daftar Kelas</h1>
        <p class="print-info">
            Sistem Manajemen Sekolah<br>
            {{ request('year') ? 'Tahun ajaran ' . request('year') : 'Semua tahun ajaran' }}
            - Dicetak {{ now('Asia/Makassar')->translatedFormat('j F Y') }}
        </p>
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('classes.index') }}" class="filter-bar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kelas" autofocus>
            @include('partials.search-button', ['url' => route('classes.index')])
                <select name="year" onchange="this.form.submit()">
                <option value="">Tahun ajaran</option>
                @foreach ($academicYears as $year)
                    <option value="{{ $year }}" @selected(request('year') === $year)>{{ $year }}</option>
                @endforeach
            </select>
        </form>
        <div class="toolbar">
            <span class="total-count">Total: {{ number_format($classes->count(), 0, ',', '.') }} kelas</span>
            <div class="action-group">
                <button type="button" class="button-cancel button-print" onclick="window.print()">Cetak</button>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('classes.create') }}" class="button-add">+ Tambah Kelas</a>
                @endif
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Tahun Ajaran</th>
                        <th class="number">Jumlah Siswa</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="action-column">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classes as $class)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $class->name }}</td>
                            <td>{{ $class->academic_year }}</td>
                            <td class="number">{{ number_format($class->student_count, 0, ',', '.') }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td class="action-column">
                                    <div class="action-group">
                                        <a href="{{ route('classes.edit', $class) }}" class="button-edit" title="Ubah" aria-label="Ubah">@include('partials.icon-edit')</a>
                                        <form action="{{ route('classes.destroy', $class->id) }}" method="POST"
                                            data-confirm="Yakin ingin menghapus kelas ini?">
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}">Data kelas tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection