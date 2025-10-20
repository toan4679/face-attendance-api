<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes';
    protected $primaryKey = 'class_id';
    protected $fillable = [
        'class_name', 'subject_id', 'lecturer_id',
        'semester', 'year', 'room', 'schedule'
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id', 'subject_id');
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class, 'lecturer_id', 'lecturer_id');
    }

    public function sessions()
    {
        return $this->hasMany(AttendanceSession::class, 'class_id', 'class_id');
    }
}
