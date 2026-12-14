<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'operator.sekolah.4617@gmail.com'],
            [
                'name' => 'Operator Sekolah',
                'password' => 'admin12345',
                'role' => 'admin',
                'archived' => false,
            ]
        );
    }
}
