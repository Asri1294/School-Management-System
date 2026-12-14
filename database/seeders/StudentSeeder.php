<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            'Kelas 1' => [
                'entry_year' => '26',
                'email' => 'fahri.alamsyah.7314@gmail.com',
                'students' => [
                    ['Muhammad Fahri Alamsyah', '2019-02-18', 'active'],
                    ['Nisa Rahmadani', '2019-06-29', 'active'],
                    ['Ahmad Fauzan', '2019-10-04', 'active'],
                    ['Dinda Pertiwi', '2019-03-11', 'active'],
                    ['Zaki Ramadhan', '2019-08-19', 'active'],
                    ['Kayla Azzahra', '2020-01-07', 'active'],
                    ['Ilham Bagus Syaputra', '2019-05-23', 'active'],
                    ['Raisa Anggraini', '2019-11-16', 'active'],
                    ['Alfin Maulidan', '2019-04-02', 'active'],
                    ['Salsabila Nurul Aini', '2019-09-12', 'active'],
                    ['Fadil Akbar Tahir', '2019-07-28', 'active'],
                    ['Tiara Maharani', '2020-02-14', 'transferred'],
                    ['Rehan Hidayat', '2019-12-05', 'active'],
                ],
            ],
            'Kelas 2' => [
                'entry_year' => '25',
                'email' => 'sari.handayani.2086@gmail.com',
                'students' => [
                    ['Sari Handayani', '2018-04-15', 'active'],
                    ['Andi Gilang Pratama', '2018-08-22', 'active'],
                    ['Yuni Astuti', '2018-11-11', 'transferred'],
                    ['Naufal Rizqullah', '2018-03-09', 'active'],
                    ['Fitriani', '2018-07-17', 'active'],
                    ['Rizky Maulana', '2018-12-24', 'active'],
                    ['Aisyah Khumaira', '2019-01-13', 'active'],
                    ['Dafa Alfarizi', '2018-05-30', 'active'],
                    ['Melati Sukma', '2018-09-06', 'active'],
                    ['Iqbal Hermawan', '2018-06-18', 'active'],
                ],
            ],
            'Kelas 3' => [
                'entry_year' => '24',
                'email' => 'teguh.prasetyo.5921@gmail.com',
                'students' => [
                    ['Teguh Prasetyo', '2017-01-30', 'active'],
                    ['Melly Marlina', '2017-07-09', 'active'],
                    ['Farhan Aditya', '2017-03-21', 'active'],
                    ['Nadya Febriani', '2017-10-15', 'active'],
                    ['Haikal Rahman', '2017-05-04', 'active'],
                    ['Nurhaliza Amir', '2017-08-27', 'active'],
                    ['Galih', '2017-12-12', 'transferred'],
                    ['Zahra Kamila', '2018-02-08', 'active'],
                    ['Bayu Setiawan', '2017-06-19', 'active'],
                ],
            ],
            'Kelas 4' => [
                'entry_year' => '23',
                'email' => 'rian.anwar.3478@gmail.com',
                'students' => [
                    ['Rian Anwar', '2016-03-25', 'active'],
                    ['Desi Wulandari', '2016-09-14', 'active'],
                    ['Arya Kurniawan', '2016-02-11', 'active'],
                    ['Syifa Fadhilah', '2016-07-03', 'active'],
                    ['Dimas Anggara', '2016-11-28', 'active'],
                    ['Putri Auliah', '2016-04-17', 'active'],
                    ['Sandi Gunawan', '2016-08-09', 'transferred'],
                    ['Ningsi Lestari', '2017-01-22', 'active'],
                    ['Yoga Permadi', '2016-05-31', 'active'],
                ],
            ],
            'Kelas 5' => [
                'entry_year' => '22',
                'email' => 'zulkifli.6205@gmail.com',
                'students' => [
                    ['Zulkifli', '2015-02-03', 'active'],
                    ['Misna Permatasari', '2015-08-27', 'active'],
                    ['Akbar Rasyid', '2015-04-16', 'active'],
                    ['Maya Safitri', '2015-11-09', 'active'],
                    ['Rendi Firmansyah', '2015-06-21', 'active'],
                    ['Winda Oktaviani', '2015-09-30', 'transferred'],
                    ['Imran Halim', '2015-01-12', 'active'],
                    ['Nabila Husna', '2015-07-18', 'active'],
                    ['Wahyu Nugroho', '2015-12-29', 'active'],
                ],
            ],
            'Kelas 6' => [
                'entry_year' => '21',
                'email' => 'raka.wijaya.8143@gmail.com',
                'students' => [
                    ['Raka Wijaya', '2014-05-19', 'active'],
                    ['Mega Puspita', '2014-12-07', 'active'],
                    ['Fikri Ansar', '2014-03-14', 'active'],
                    ['Anisa Fitri', '2014-08-26', 'active'],
                    ['Hendra Lukman', '2014-10-02', 'active'],
                ],
            ],
        ];

        foreach ($classes as $className => $data) {
            $class = SchoolClass::where('name', $className)
                ->where('academic_year', '2026/2027')
                ->firstOrFail();

            foreach ($data['students'] as $index => $row) {
                $nis = $data['entry_year'] . sprintf('%02d', $index + 1);

                $userId = null;

                if ($index === 0) {
                    $user = User::updateOrCreate(
                        ['email' => $data['email']],
                        [
                            'name' => $row[0],
                            'password' => 'siswa12345',
                            'role' => 'student',
                            'archived' => false,
                        ]
                    );
                    $userId = $user->id;
                }

                Student::updateOrCreate(
                    ['nis' => $nis],
                    [
                        'user_id' => $userId,
                        'class_id' => $class->id,
                        'full_name' => $row[0],
                        'date_of_birth' => $row[1],
                        'status' => $row[2],
                        'archived' => false,
                    ]
                );
            }
        }
    }
}
