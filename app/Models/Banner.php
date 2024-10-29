<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{

    use HasFactory;

    const  DIRECTORY='storage/banner/';
    protected $table = 'banners';
    protected $fillable = [
        'banner',
    ];
}
