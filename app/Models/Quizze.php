<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quizze extends Model
{
    use HasFactory;

    protected $table = 'quizzes';
    protected $fillable = [
        'title','course_id','time_limit'
    ];
}
