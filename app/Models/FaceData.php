<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaceData extends Model
{
    protected $primaryKey = 'face_id';
    protected $fillable = ['image_url', 'embedding_vector'];
    protected $casts = ['embedding_vector' => 'array'];

    public function student()
    {
        return $this->hasOne(Student::class, 'face_id', 'face_id');
    }
}
