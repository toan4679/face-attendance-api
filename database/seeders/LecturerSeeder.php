<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Lecturer;

class LecturerSeeder extends Seeder
{
    public function run(): void
    {
        $lecturers = User::whereHas('role', fn($q) => $q->where('role_name', 'lecturer'))->get();

        foreach ($lecturers as $i => $u) {
            Lecturer::create([
                'user_id' => $u->user_id,
                'lecturer_code' => 'GV' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'full_name' => $u->name,
                'department' => 'CNTT',
                'email_school' => $u->email,
                'phone' => '09012345' . $i
            ]);
        }
    }
}
