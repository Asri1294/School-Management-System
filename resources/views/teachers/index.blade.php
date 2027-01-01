@extends('layouts.app')

@section('title', 'Daftar Guru')

@section('content')
    <div class="temp-card">
        <h1 class="page-title">Daftar Guru</h1>
        <p class="print-info">
            Sistem Manajemen Sekolah<br>
            Dicetak {{ now('Asia/Makassar')->translatedFormat('j F Y') }}
        </p>
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('teachers.index') }}" class="filter-bar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIP" autofocus>
            @include('partials.search-button', ['url' => route('teachers.index')])
            <select name="sort" onchange="this.form.submit()">
                <option value="">Urutkan</option>
                <option value="za" @selected(request('sort') === 'za')>Nama Z-A</option>
            </select>
        </form>
        <div class="toolbar">
            <span class="total-count">Total: {{ number_format($teachers->count(), 0, ',', '.') }} guru</span>
            <div class="action-group">
                <button type="button" class="button-cancel button-print" onclick="window.print()">Cetak</button>
                <a href="{{ route('teachers.export', request()->query()) }}" class="button-cancel button-print button-export">Ekspor CSV</a>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('teachers.create') }}" class="button-add">+ Tambah Guru</a>
                @endif
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Mata Pelajaran</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="action-column">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $teacher->nip ?? '-' }}</td>
                            <td>{{ $teacher->full_name }}</td>
                            <td>{{ $teacher->email ?? '-' }}</td>
                            <td>{{ $teacher->phone ?? '-' }}</td>
                            <td>
                                <div class="label-list">
                                    @forelse ($teacher->subjects as $subject)
                                        <span class="badge badge-info" title="{{ $subject->name }}">{{ $subject->code }}</span>
                                    @empty
                                        -
                                    @endforelse
                                </div>
                            </td>
                            @if (auth()->user()->role === 'admin')
                                <td class="action-column">
                                    <div class="action-group">
                                        <a href="{{ route('teachers.edit', $teacher) }}" class="button-edit" title="Ubah" aria-label="Ubah">@include('partials.icon-edit')</a>
                                        <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST"
                                            data-confirm="Yakin ingin menghapus data guru ini?">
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}">Data guru tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection