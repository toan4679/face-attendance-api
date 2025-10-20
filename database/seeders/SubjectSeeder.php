<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['subject_code' => 'HT3', 'subject_name' => 'Lập trình Java', 'credits' => 3],
            ['subject_code' => 'HT7', 'subject_name' => 'Cơ sở dữ liệu', 'credits' => 3],
            ['subject_code' => 'HT11', 'subject_name' => 'Mạng máy tính', 'credits' => 3],
        ];

        foreach ($subjects as $s) {
            Subject::create($s);
        }
    }
}
