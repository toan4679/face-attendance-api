<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    protected $table = 'attendance_sessions';
    protected $primaryKey = 'session_id';
    protected $fillable = [
        'class_id', 'lecturer_id', 'date',
        'time_start', 'time_end', 'status', 'note'
    ];

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id', 'class_id');
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class, 'lecturer_id', 'lecturer_id');
    }

    public function records()
    {
        return $this->hasMany(AttendanceRecord::class, 'session_id', 'session_id');
    }
}
