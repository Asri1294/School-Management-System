<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            ['nip' => '198703142022122004', 'name' => 'Rahmawati', 'phone' => '085244176038', 'email' => 'rahmawati.sd87@gmail.com', 'subjects' => ['MTK', 'BIN', 'PANCASILA', 'MUSIK', 'MULOK']],
            ['nip' => null, 'name' => 'Yulianti', 'phone' => '082190542271', 'email' => 'yuli.anti02@gmail.com', 'subjects' => ['MTK', 'BIN', 'PANCASILA', 'MUSIK', 'MULOK']],
            ['nip' => null, 'name' => 'Basri', 'phone' => null, 'email' => 'basri.mengajar@gmail.com', 'subjects' => ['MTK', 'BIN', 'PANCASILA', 'MUSIK', 'MULOK', 'IPAS']],
            ['nip' => '198411252023032007', 'name' => 'Sri Wahyuni', 'phone' => '081352067719', 'email' => 'sriwahyuni1984.id@gmail.com', 'subjects' => ['MTK', 'BIN', 'PANCASILA', 'MUSIK', 'MULOK', 'IPAS']],
            ['nip' => null, 'name' => 'Lilis Suryani', 'phone' => '085311829406', 'email' => 'lilis.suryani95@gmail.com', 'subjects' => ['MTK', 'BIN', 'PANCASILA', 'MUSIK', 'MULOK', 'IPAS']],
            ['nip' => '199206182023031016', 'name' => 'Haerul', 'phone' => null, 'email' => 'haerul.gurukelas@gmail.com', 'subjects' => ['MTK', 'BIN', 'PANCASILA', 'MUSIK', 'MULOK', 'IPAS']],
            ['nip' => null, 'name' => 'Ridwan Hamid', 'phone' => '082273405518', 'email' => 'ridwanhamid.pai@gmail.com', 'subjects' => ['PAI']],
            ['nip' => '199009022022121011', 'name' => 'Muh. Irfan', 'phone' => '081230954467', 'email' => 'irfan.pjok90@gmail.com', 'subjects' => ['PJOK']],
            ['nip' => null, 'name' => 'Nurjannah', 'phone' => null, 'email' => 'nurjannah.eng@gmail.com', 'subjects' => ['BING']],
        ];

        foreach ($teachers as $row) {
            $user = User::updateOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['name'],
                    'password' => 'guru12345',
                    'role' => 'teacher',
                    'archived' => false,
                ]
            );

            $teacher = Teacher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip' => $row['nip'],
                    'full_name' => $row['name'],
                    'phone' => $row['phone'],
                    'archived' => false,
                ]
            );

            $subjectIds = Subject::whereIn('code', $row['subjects'])->pluck('id');
            $teacher->subjects()->sync($subjectIds);
        }
    }
}
