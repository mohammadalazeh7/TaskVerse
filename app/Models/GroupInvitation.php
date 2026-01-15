<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'inviter_id',
        'invitee_id',
        'invitee_email',
        'status',
        'expires_at',
    ];

    // المجموعة المرتبطة بالدعوة
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    // المستخدم الذي أرسل الدعوة
    public function inviter()
    {
        return $this->belongsTo(User::class, 'inviter_id');
    }

    // المستخدم المدعو (إن كان مسجل)
    public function invitee()
    {
        return $this->belongsTo(User::class, 'invitee_id');
    }
}
