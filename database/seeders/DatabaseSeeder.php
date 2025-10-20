<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            LecturerSeeder::class,
            StudentSeeder::class,
            SubjectSeeder::class,
            ClassSeeder::class,
            AttendanceSessionSeeder::class,
            AttendanceRecordSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}
