@php $today = now('Asia/Makassar')->dayOfWeekIso; @endphp

<div class="temp-card schedule-card">
    @if ($schedulesByDay->isEmpty())
        <h2>Jadwal Pelajaran</h2>
        <p class="note">Jadwal untuk kelas ini belum tersedia.</p>
    @else
        <div class="schedule-heading">
            <div>
                <h2>Jadwal Pelajaran</h2>
                <p class="print-info">Nama: {{ $student->full_name }} | {{ $student->class_name }} | NIS {{ $student->nis }}</p>
                <p class="note">Semester {{ $semester }}, tahun ajaran {{ $student->academic_year }}</p>
            </div>
            <div class="schedule-legend" aria-hidden="true">
                <span><i class="dot-subject"></i>Mata Pelajaran</span>
                <span><i class="dot-activity"></i>Kegiatan / Istirahat</span>
            </div>
            <button type="button" class="button-primary button-print" onclick="window.print()">Cetak Jadwal</button>
        </div>

        <div class="schedule-grid">
            @foreach ([1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'] as $dayNumber => $dayName)
                <div class="schedule-day {{ $dayNumber === $today ? 'today' : '' }}">
                    <div class="schedule-day-header">
                        <span>{{ $dayName }}</span>
                        @if ($dayNumber === $today)
                            <span class="schedule-today-mark">Hari ini</span>
                        @endif
                    </div>
                    <ul>
                        @forelse ($schedulesByDay->get($dayNumber, []) as $row)
                            @php
                                $itemName = $row->subject->name ?? $row->activity;
                                $rowClass = 'schedule-subject';
                                if (! $row->subject) {
                                    $rowClass = stripos((string) $row->activity, 'istirahat') !== false
                                        ? 'schedule-activity schedule-break'
                                        : 'schedule-activity';
                                }
                            @endphp
                            <li class="{{ $rowClass }}">
                                <span class="schedule-time">{{ str_replace(':', '.', substr($row->start_time, 0, 5)) }}-{{ str_replace(':', '.', substr($row->end_time, 0, 5)) }}</span>
                                <span class="schedule-name">{{ $itemName }}</span>
                            </li>
                        @empty
                            <li class="schedule-empty">Tidak ada jadwal.</li>
                        @endforelse
                    </ul>
                </div>
            @endforeach
        </div>
    @endif
</div>