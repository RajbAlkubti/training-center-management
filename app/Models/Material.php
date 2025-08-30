<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    //

    protected $fillable = [
        'course_id',
        'file_name',
        'file_path',
        'title',
        'description',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
