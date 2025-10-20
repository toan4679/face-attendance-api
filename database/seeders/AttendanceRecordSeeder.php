<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Student;
use Carbon\Carbon;

class AttendanceRecordSeeder extends Seeder
{
    public function run(): void
    {
        $sessions = AttendanceSession::all();
        $students = Student::all();

        foreach ($sessions as $session) {
            foreach ($students as $stu) {
                AttendanceRecord::create([
                    'session_id' => $session->session_id,
                    'student_id' => $stu->student_id,
                    'attendance_time' => rand(0, 1) ? Carbon::now() : null,
                    'status' => rand(0, 1) ? 'Present' : 'Absent',
                    'verified_by_face' => rand(0, 1),
                    'confidence_score' => rand(80, 100) / 100
                ]);
            }
        }
    }
}
