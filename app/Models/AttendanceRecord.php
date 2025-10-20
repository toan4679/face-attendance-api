<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    protected $primaryKey = 'record_id';
    protected $fillable = [
        'session_id', 'student_id', 'attendance_time',
        'status', 'verified_by_face', 'confidence_score'
    ];

    public function session()
    {
        return $this->belongsTo(AttendanceSession::class, 'session_id', 'session_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}
