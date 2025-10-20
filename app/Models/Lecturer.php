<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    protected $primaryKey = 'lecturer_id';
    protected $fillable = [
        'user_id', 'lecturer_code', 'full_name',
        'department', 'email_school', 'phone'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function classes()
    {
        return $this->hasMany(ClassModel::class, 'lecturer_id', 'lecturer_id');
    }
}
