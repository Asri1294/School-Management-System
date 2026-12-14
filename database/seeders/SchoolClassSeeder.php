<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            SchoolClass::updateOrCreate(
                ['name' => 'Kelas ' . $i, 'academic_year' => '2026/2027'],
                ['archived' => false]
            );
        }
    }
}
