<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    const  DIRECTORY = 'storage/courses/';
    protected $table = 'courses';
    protected $fillable = [
        'title', 'thumbnail', 'description', 'price', 'is_paid', 'author',
    ];

   public function syllabus()
   {
       return $this->hasMany(Syllabus::class , 'course_id');
   }
   public function scopeWithSyllabus($query ,$id){
       return $query->with('syllabus')->where('id',$id)->first();
   }
   public function coursebuy(){
       return $this->hasMany(CourseBuy::class , 'course_id');
   }
}
