<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'content'];

    // صاحب التعليق
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // polymorphic relation لأي كائن يمكن التعليق عليه (Task, Message, Group)
    public function commentable()
    {
        return $this->morphTo();
    }
}
