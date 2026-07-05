<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomNotification extends Model
{
    use HasFactory;
    const PUBLIC=0;
    const PRIVATE=1;
    const READ=1;
    const UNREAD=0;
    const DELETED=1;
    const NOT_DELETED=0;
    protected $table = 'custom_notifications';
    protected $fillable = [
        'user_id', 'message', 'is_read', 'is_deleted', 'status', 'banner_id', 'type',
    ];
}
