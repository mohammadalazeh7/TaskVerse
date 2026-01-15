<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Friendship extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'friend_id'];

    // المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // الصديق
    public function friend()
    {
        return $this->belongsTo(User::class, 'friend_id');
    }
}
