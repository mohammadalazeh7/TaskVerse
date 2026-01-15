<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['sender_id', 'receiver_id', 'content'];

    // المرسل
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // المستقبل
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // التعليقات على الرسالة
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // المرفقات
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
}
