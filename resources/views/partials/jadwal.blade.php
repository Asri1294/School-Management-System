@php $hariIni = now('Asia/Makassar')->dayOfWeekIso; @endphp

<div class="temp-card jadwal-kartu">
    @if ($jadwal->isEmpty())
        <h2>Jadwal Pelajaran</h2>
        <p class="note">Jadwal untuk kelas ini belum tersedia.</p>
    @else
        <div class="jadwal-judul">
            <div>
                <h2>Jadwal Pelajaran</h2>
                <p class="info-cetak">Nama: {{ $student->full_name }} | {{ $student->class_name }} | NIS {{ $student->nis }}</p>
                <p class="note">Semester {{ $semester }}, tahun ajaran {{ $student->academic_year }}</p>
            </div>
            <div class="jadwal-legenda" aria-hidden="true">
                <span><i class="titik-mapel"></i>Mata Pelajaran</span>
                <span><i class="titik-kegiatan"></i>Kegiatan / Istirahat</span>
            </div>
            <button type="button" class="tombol-utama tombol-cetak" onclick="window.print()">Cetak Jadwal</button>
        </div>

        <div class="jadwal-grid">
            @foreach ([1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'] as $nomor => $namaHari)
                <div class="jadwal-hari {{ $nomor === $hariIni ? 'hari-ini' : '' }}">
                    <div class="jadwal-kepala">
                        <span>{{ $namaHari }}</span>
                        @if ($nomor === $hariIni)
                            <span class="jadwal-tanda">Hari ini</span>
                        @endif
                    </div>
                    <ul>
                        @forelse ($jadwal->get($nomor, []) as $baris)
                            @php
                                $namaBaris = $baris->subject->name ?? $baris->activity;
                                $kelasBaris = 'jadwal-mapel';
                                if (! $baris->subject) {
                                    $kelasBaris = stripos((string) $baris->activity, 'istirahat') !== false
                                        ? 'jadwal-kegiatan jadwal-istirahat'
                                        : 'jadwal-kegiatan';
                                }
                            @endphp
                            <li class="{{ $kelasBaris }}">
                                <span class="jadwal-jam">{{ str_replace(':', '.', substr($baris->start_time, 0, 5)) }}-{{ str_replace(':', '.', substr($baris->end_time, 0, 5)) }}</span>
                                <span class="jadwal-nama">{{ $namaBaris }}</span>
                            </li>
                        @empty
                            <li class="jadwal-kosong">Tidak ada jadwal.</li>
                        @endforelse
                    </ul>
                </div>
            @endforeach
        </div>
    @endif
</div>