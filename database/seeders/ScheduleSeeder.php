<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Urutan teks: Senin sampai Sabtu. Angka = banyaknya jam pelajaran
        $timetable = [
            'Kelas 1' => ['PANCASILA:2 MUSIK:3', 'PJOK:3 MTK:2', 'BIN:3 PANCASILA:2', 'PAI:3 BIN:2', 'MTK:3 MULOK:2', 'KOKU:5'],
            'Kelas 2' => ['PANCASILA:2 BIN:3', 'PJOK:3 MUSIK:3', 'MTK:3 BIN:3', 'BIN:2 PANCASILA:2 MULOK:2', 'PAI:3 MTK:2', 'KOKU:6'],
            'Kelas 3' => ['PANCASILA:2 IPAS:2 BIN:3', 'PJOK:3 MTK:2 MULOK:2', 'BIN:3 PANCASILA:2 MUSIK:2', 'MTK:3 PAI:3 MUSIK:1', 'IPAS:3 BING:2', 'KOKU:7'],
            'Kelas 4' => ['MTK:2 IPAS:2 MUSIK:3', 'PAI:3 BIN:2 PANCASILA:2', 'PJOK:3 BING:2 MULOK:2', 'MTK:3 IPAS:3', 'BIN:3 PANCASILA:2', 'KOKU:7'],
            'Kelas 5' => ['MTK:3 BING:2 MULOK:2', 'BIN:3 PANCASILA:1 PAI:3', 'PJOK:3 MTK:2 PANCASILA:2', 'IPAS:3 MUSIK:3 PANCASILA:1', 'BIN:3 IPAS:2', 'KOKU:6'],
            'Kelas 6' => ['PAI:3 PANCASILA:2 MULOK:2', 'MTK:3 PANCASILA:2 IPAS:2', 'PJOK:3 MUSIK:2 BIN:2', 'MTK:3 BIN:4', 'IPAS:3 BING:2', 'KOKU:7'],
        ];

        // Jam ke-1 sampai ke-7. Istirahat 09.15-09.45 ada di antara jam ke-3 dan ke-4
        $periods = [
            ['07:30', '08:05'], ['08:05', '08:40'], ['08:40', '09:15'],
            ['09:45', '10:20'], ['10:20', '10:55'], ['10:55', '11:30'], ['11:30', '12:05'],
        ];

        $subjectIds = Subject::pluck('id', 'code');

        DB::transaction(function () use ($timetable, $periods, $subjectIds) {
            foreach ($timetable as $className => $week) {
                $schoolClass = SchoolClass::where('name', $className)
                    ->where('academic_year', '2026/2027')
                    ->where('archived', 0)
                    ->firstOrFail();

                // Bersihkan dulu supaya tidak dobel kalau dijalankan ulang
                Schedule::where('class_id', $schoolClass->id)->where('semester', 1)->delete();

                foreach ($week as $dayIndex => $dayText) {
                    $baseData = ['class_id' => $schoolClass->id, 'semester' => 1, 'day' => $dayIndex + 1];

                    Schedule::create($baseData + [
                        'activity' => $dayIndex === 0 ? 'Upacara' : 'Apel Pagi dan Literasi Numerasi',
                        'start_time' => '07:00', 'end_time' => '07:30',
                    ]);
                    Schedule::create($baseData + [
                        'activity' => 'Istirahat',
                        'start_time' => '09:15', 'end_time' => '09:45',
                    ]);

                    $period = 0;
                    foreach (explode(' ', $dayText) as $block) {
                        [$code, $hours] = explode(':', $block);
                        $hours = (int) $hours;

                        while ($hours > 0) {
                            // Blok dipotong kalau melewati istirahat
                            $take = $period < 3 ? min($hours, 3 - $period) : $hours;

                            Schedule::create($baseData + [
                                'subject_id' => $code === 'KOKU' ? null : $subjectIds[$code],
                                'activity' => $code === 'KOKU' ? 'Kokurikuler' : null,
                                'start_time' => $periods[$period][0],
                                'end_time' => $periods[$period + $take - 1][1],
                            ]);

                            $period += $take;
                            $hours -= $take;
                        }
                    }
                }
            }
        });
    }
}
