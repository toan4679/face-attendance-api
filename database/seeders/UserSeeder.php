<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('role_name', 'admin')->first();
        $lecturerRole = Role::where('role_name', 'lecturer')->first();
        $studentRole = Role::where('role_name', 'student')->first();

        // Admin
        User::create([
            'username' => 'admin',
            'name' => 'System Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('Admin@123'),
            'role_id' => $adminRole->role_id
        ]);

        // Giảng viên
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'username' => "gv00$i",
                'name' => "Giảng viên $i",
                'email' => "gv00$i@tlu.edu.vn",
                'password' => Hash::make('123456'),
                'role_id' => $lecturerRole->role_id
            ]);
        }

        // Sinh viên
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'username' => "sv00$i",
                'name' => "Sinh viên $i",
                'email' => "sv00$i@tlu.edu.vn",
                'password' => Hash::make('123456'),
                'role_id' => $studentRole->role_id
            ]);
        }
    }
}
