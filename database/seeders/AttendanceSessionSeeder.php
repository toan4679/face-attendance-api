<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AttendanceSession;
use App\Models\ClassModel;
use Carbon\Carbon;

class AttendanceSessionSeeder extends Seeder
{
    public function run(): void
    {
        $classes = ClassModel::all();

        foreach ($classes as $class) {
            for ($i = 1; $i <= 3; $i++) {
                AttendanceSession::create([
                    'class_id' => $class->class_id,
                    'lecturer_id' => $class->lecturer_id,
                    'date' => Carbon::now()->subDays(7 - $i),
                    'time_start' => '08:00',
                    'time_end' => '09:45',
                    'status' => $i == 3 ? 'Pending' : 'Closed',
                    'note' => "Buổi học $i của lớp {$class->class_name}"
                ]);
            }
        }
    }
}
