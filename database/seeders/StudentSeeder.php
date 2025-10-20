<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::whereHas('role', fn($q) => $q->where('role_name', 'student'))->get();

        foreach ($students as $i => $u) {
            Student::create([
                'user_id' => $u->user_id,
                'student_code' => 'SV' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'full_name' => $u->name,
                'gender' => $i % 2 == 0 ? 'Nam' : 'Nữ',
                'class_name' => 'D21CNPM01',
                'dob' => '2003-01-' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                'email_school' => $u->email,
                'phone' => '09123456' . $i
            ]);
        }
    }
}
