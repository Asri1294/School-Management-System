<h2>Jadwal Pelajaran</h2>

@if ($jadwal->isEmpty())
    <p class="note">Jadwal untuk kelas ini belum tersedia.</p>
@else
    <p class="note">Semester {{ $semester }}, tahun ajaran {{ $student->academic_year }}</p>

    <div class="jadwal-grid">
        @foreach ([1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'] as $nomor => $namaHari)
            <div>
                <h3>{{ $namaHari }}</h3>
                <table class="tabel-pengampu">
                    @forelse ($jadwal->get($nomor, []) as $baris)
                        <tr>
                            <td class="jadwal-jam">{{ str_replace(':', '.', substr($baris->start_time, 0, 5)) }}-{{ str_replace(':', '.', substr($baris->end_time, 0, 5)) }}</td>
                            <td>{{ $baris->subject->name ?? $baris->activity }}</td>
                        </tr>
                    @empty
                        <tr><td>Tidak ada jadwal.</td></tr>
                    @endforelse
                </table>
            </div>
        @endforeach
    </div>
@endif