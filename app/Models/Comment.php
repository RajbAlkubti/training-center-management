<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Comment extends Model
{
    protected $fillable = ['content', 'user_id', 'course_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
