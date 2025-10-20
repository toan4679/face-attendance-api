<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClassModel;
use App\Models\Lecturer;
use App\Models\Subject;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $lecturers = Lecturer::all();
        $subjects = Subject::all();

        foreach ($subjects as $i => $subj) {
            ClassModel::create([
                'class_name' => "D21CNPM01-" . $subj->subject_code,
                'subject_id' => $subj->subject_id,
                'lecturer_id' => $lecturers[$i % count($lecturers)]->lecturer_id,
                'semester' => 'HK1-2025',
                'year' => '2025-2026',
                'room' => 'A' . rand(101, 105),
                'schedule' => 'Thứ ' . rand(2, 6) . ', Tiết 1-3'
            ]);
        }
    }
}
