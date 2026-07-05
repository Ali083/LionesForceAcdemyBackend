<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Syllabus extends Model
{
    use HasFactory;
    const DIRECTORY='storage/syllabus/';
    const THUMBNAIL_DIRECTORY='storage/thumbnails/';
    protected $table = 'syllabi';
    protected $fillable = [
        'course_id', 'name', 'file', 'thumbnail',
    ];
    public function course(){
        return $this->belongsTo(Course::class);
    }
}
