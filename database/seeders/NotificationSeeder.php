<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        foreach ($users as $u) {
            $u->notifications()->createMany([
                [
                    'title' => 'Chào mừng bạn!',
                    'message' => 'Chúc bạn học kỳ mới thành công.',
                    'is_read' => false
                ],
                [
                    'title' => 'Cập nhật hệ thống',
                    'message' => 'Ứng dụng điểm danh bằng khuôn mặt đã được nâng cấp.',
                    'is_read' => true
                ]
            ]);
        }
    }
}
