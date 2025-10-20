<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'student_id';
    protected $fillable = [
        'user_id', 'student_code', 'full_name', 'gender',
        'class_name', 'dob', 'email_school', 'phone', 'face_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function face()
    {
        return $this->belongsTo(FaceData::class, 'face_id', 'face_id');
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class, 'student_id', 'student_id');
    }
}
