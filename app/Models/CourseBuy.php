<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseBuy extends Model
{
    use HasFactory;
    protected $table = 'course_buys';

    const  DIRECTORY = 'storage/proof/';
    const NEW='0';
    const ACCEPTED='1';
    const PENDING='2';
    const REJECTED='3';
    protected $fillable = [
        'trx_id','course_id','user_id','price','status','proof',
    ];
    public function scopeWithCourse($query){
        return $query->with('course:id,title,description,thumbnail');
    }
    public function scopeWithUserCourse($query){
        return $query->with('course')->with('user');
    }
    public function course(){
        return $this->belongsTo(Course::class , 'course_id');
    }
    public function user(){
        return $this->belongsTo(User::class , 'user_id');
    }
}
