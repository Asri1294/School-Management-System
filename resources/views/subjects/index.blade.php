@extends('layouts.app')

@section('title', 'Daftar Mata Pelajaran')

@section('content')
    <div class="temp-card">
        <h1 class="page-title">Daftar Mata Pelajaran</h1>
        <p class="print-info">
            Sistem Manajemen Sekolah<br>
            Dicetak {{ now('Asia/Makassar')->translatedFormat('j F Y') }}
        </p>
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('subjects.index') }}" class="filter-bar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama" autofocus>
            @include('partials.search-button', ['url' => route('subjects.index')])
            <select name="sort" onchange="this.form.submit()">
                <option value="">Urutkan</option>
                <option value="za" @selected(request('sort') === 'za')>Nama Z-A</option>
                <option value="code" @selected(request('sort') === 'code')>Urut kode</option>
            </select>
        </form>
        <div class="toolbar">
            <span class="total-count">Total: {{ number_format($subjects->count(), 0, ',', '.') }} mata pelajaran</span>
            <div class="action-group">
                <button type="button" class="button-cancel button-print" onclick="window.print()">Cetak</button>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('subjects.create') }}" class="button-add">+ Tambah Mata Pelajaran</a>
                @endif
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        @if (auth()->user()->role === 'admin')
                            <th class="action-column">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subjects as $subject)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $subject->code }}</td>
                            <td>{{ $subject->name }}</td>
                            <td>
                                <div class="label-list">
                                    @forelse ($subject->teachers as $teacher)
                                        <span class="badge badge-info">{{ $teacher->full_name }}</span>
                                    @empty
                                        <span class="note">Belum ada guru</span>
                                    @endforelse
                                </div>
                            </td>
                            @if (auth()->user()->role === 'admin')
                                <td class="action-column">
                                    <div class="action-group">
                                        <a href="{{ route('subjects.edit', $subject) }}" class="button-edit" title="Ubah" aria-label="Ubah">@include('partials.icon-edit')</a>
                                        <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST"
                                            data-confirm="Yakin ingin menghapus mata pelajaran ini?">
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}">Data mata pelajaran tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection