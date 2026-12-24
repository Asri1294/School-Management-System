@php $hariIni = now('Asia/Makassar')->dayOfWeekIso; @endphp

<div class="temp-card jadwal-kartu">
    <h2>Jadwal Pelajaran</h2>

    @if ($jadwal->isEmpty())
        <p class="note">Jadwal untuk kelas ini belum tersedia.</p>
    @else
        <p class="note">Semester {{ $semester }}, tahun ajaran {{ $student->academic_year }}</p>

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
                            <li class="{{ $baris->subject ? '' : 'jadwal-kegiatan' }}">
                                <span class="jadwal-jam">{{ str_replace(':', '.', substr($baris->start_time, 0, 5)) }}-{{ str_replace(':', '.', substr($baris->end_time, 0, 5)) }}</span>
                                <span>{{ $baris->subject->name ?? $baris->activity }}</span>
                            </li>
                        @empty
                            <li>Tidak ada jadwal.</li>
                        @endforelse
                    </ul>
                </div>
            @endforeach
        </div>
    @endif
</div>