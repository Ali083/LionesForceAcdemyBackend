<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questions extends Model
{
    use HasFactory;

    protected $table = "questions";
    protected $fillable=[
       'quiz_id','question','options','correct_answer'
    ];

    public function getOptionsAttribute($value)
    {
        return json_decode($value);
    }
}
