<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            ['code' => 'MTK', 'name' => 'Matematika'],
            ['code' => 'BIN', 'name' => 'Bahasa Indonesia'],
            ['code' => 'PAI', 'name' => 'Pendidikan Agama Islam dan Budi Pekerti'],
            ['code' => 'PANCASILA', 'name' => 'Pendidikan Pancasila'],
            ['code' => 'PJOK', 'name' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan'],
            ['code' => 'MUSIK', 'name' => 'Seni Musik'],
            ['code' => 'MULOK', 'name' => 'Muatan Lokal'],
            ['code' => 'IPAS', 'name' => 'Ilmu Pengetahuan Alam dan Sosial'],
            ['code' => 'BING', 'name' => 'Bahasa Inggris'],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(
                ['code' => $subject['code']],
                ['name' => $subject['name']]
            );
        }
    }
}
